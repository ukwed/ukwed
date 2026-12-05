<#
.SYNOPSIS
    Rebuilds the Awards drinks files by asking the WordPress plugin to refresh,
    then downloads the results next to this script.

.DESCRIPTION
    Uses the Drinks report REST endpoints added by the Catering & Drinks
    Reports plugin:

        GET  /wp-json/cffdr/v1/status
        POST /wp-json/cffdr/v1/refresh
        GET  /wp-json/cffdr/v1/file/{key}

    Credentials are read from opencode.json (the same WordPress user OpenCode
    uses). Without that file the script asks for a username and application
    password. The plugin has to be installed, active and reachable.

    The form ID and exclusion list are stored on the Drinks report page in
    WordPress; this script sends no settings unless you pass -FormId or
    -ExcludeEntryIds.

    Files written to OutDir:
        awards-drinks-entries.csv
        awards-drinks-entries.xlsx
        awards-drinks-report.html
        recent-drinks-additions.csv
        recent-drinks-additions.xlsx

.PARAMETER Site
    Site root, e.g. https://theyorkshireweddingawards.uk. Read from
    opencode.json when omitted.

.PARAMETER Username
    WordPress administrator username. Read from opencode.json when omitted.

.PARAMETER AppPassword
    WordPress application password. Read from opencode.json when omitted.

.PARAMETER FormId
    Override the form ID stored in the plugin (default: leave it alone).

.PARAMETER ExcludeEntryIds
    Override the excluded entry IDs stored in the plugin, e.g. 26,27.

.PARAMETER OutDir
    Where to write the downloads. Defaults to the "Drinks report" folder that
    holds this script; if the script lives somewhere else, a subfolder of that
    name is created instead.

.PARAMETER NoOpen
    Don't open the finished report in the default browser.

.EXAMPLE
    .\refresh-drinks-report.ps1
    .\refresh-drinks-report.ps1 -NoOpen
    .\refresh-drinks-report.ps1 -ExcludeEntryIds 26,27
#>
[CmdletBinding()]
param(
    [string]   $Site = '',
    [string]   $Username = '',
    [string]   $AppPassword = '',
    [int]      $FormId = 0,
    [string[]] $ExcludeEntryIds = $null,
    [string]   $OutDir = '',
    [switch]   $NoOpen,
    [int]      $TimeoutSec = 120
)

$ErrorActionPreference = 'Stop'
try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 } catch { }

trap {
    Write-Host ''
    Write-Host "ERROR: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

$ScriptDir = if ($PSScriptRoot) { $PSScriptRoot } else { Split-Path -Parent $MyInvocation.MyCommand.Definition }
if (-not $OutDir) {
    $OutDir = if ((Split-Path $ScriptDir -Leaf) -eq 'Drinks report') {
        $ScriptDir
    } else {
        Join-Path $ScriptDir 'Drinks report'
    }
}
if (-not (Test-Path -LiteralPath $OutDir)) {
    New-Item -ItemType Directory -Force -Path $OutDir | Out-Null
}

# Replaced with the site URL when this script is downloaded from WordPress.
$BuiltInSite = '{{SITE}}'

function Write-Step { param([string]$Message) Write-Host "  $Message" -ForegroundColor DarkGray }
function Write-Ok   { param([string]$Message) Write-Host "  $Message" -ForegroundColor Green }
function Write-Warn2{ param([string]$Message) Write-Host "  $Message" -ForegroundColor Yellow }

# ---------------------------------------------------------------- config ----

function Get-Config {
    $candidates = @(
        (Join-Path $ScriptDir 'opencode.json'),
        (Join-Path (Split-Path $ScriptDir -Parent) 'opencode.json'),
        (Join-Path (Split-Path $ScriptDir -Parent) '.opencode\opencode.json')
    )

    foreach ($path in $candidates) {
        if (-not (Test-Path -LiteralPath $path)) { continue }
        try {
            $cfg = Get-Content -LiteralPath $path -Raw | ConvertFrom-Json
            $mcp = $cfg.mcp.'wordpress-cff-mcp'
            if (-not $mcp -or -not $mcp.url) { continue }

            $site = ''
            try {
                $uri  = [Uri]([string]$mcp.url)
                $site = "$($uri.Scheme)://$($uri.Host)"
            } catch { }

            $user = ''
            $pass = ''
            if ($mcp.headers) {
                foreach ($p in $mcp.headers.PSObject.Properties) {
                    if ($p.Name -eq 'X-WP-Username')    { $user = [string]$p.Value }
                    if ($p.Name -eq 'X-WP-App-Password') { $pass = [string]$p.Value }
                }
            }

            return @{ Site = $site; Username = $user; AppPassword = $pass; Source = $path }
        }
        catch {
            Write-Warn2 "Could not read $path - $($_.Exception.Message)"
        }
    }

    if ($env:CFF_SITE_URL -and $env:CFF_WP_USER -and $env:CFF_WP_APP_PASSWORD) {
        return @{
            Site        = $env:CFF_SITE_URL
            Username    = $env:CFF_WP_USER
            AppPassword = $env:CFF_WP_APP_PASSWORD
            Source      = 'environment variables'
        }
    }

    return $null
}

$config = Get-Config
if (-not $Site) {
    if ($config -and $config.Site) {
        $Site = $config.Site
    }
    elseif ($BuiltInSite -notmatch '\{\{SITE\}\}') {
        $Site = $BuiltInSite
    }
}
if (-not $Username)    { $Username = if ($config) { $config.Username } else { '' } }
if (-not $AppPassword) { $AppPassword = if ($config) { $config.AppPassword } else { '' } }

if (-not $Site) {
    $Site = Read-Host 'Site URL (e.g. https://example.com)'
}

if (-not $Username) {
    $Username = Read-Host 'WordPress username'
}

if (-not $AppPassword) {
    $secure = Read-Host "Application password for '$Username'" -AsSecureString
    $bstr   = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
    try {
        $AppPassword = [Runtime.InteropServices.Marshal]::PtrToStringAuto($bstr)
    }
    finally {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
    }
}

if (-not $Site)        { throw "No site URL. Pass -Site." }
if (-not $Username)    { throw "No WordPress username. Pass -Username." }
if (-not $AppPassword) { throw "No application password. Pass -AppPassword." }

$Site = $Site.TrimEnd('/')
$auth = [Convert]::ToBase64String([Text.Encoding]::ASCII.GetBytes("${Username}:${AppPassword}"))
$headers = @{
    Authorization = "Basic $auth"
    'User-Agent'  = 'refresh-drinks-report/1.0'
}

if ($config -and $config.Source) {
    Write-Step "Credentials: $($config.Source)"
}
Write-Step "Site: $Site"
Write-Step "Saving to: $OutDir"

# ---------------------------------------------------------------- helpers ----

function Get-ApiError {
    param($ErrorRecord)

    $response = $ErrorRecord.Exception.Response
    if (-not $response) { return $null }

    $code = 0
    try { $code = [int]$response.StatusCode } catch { }

    $body = ''
    try {
        $stream = $response.GetResponseStream()
        if ($stream) {
            $reader = New-Object IO.StreamReader($stream)
            $body = $reader.ReadToEnd()
            $reader.Dispose()
        }
    } catch { }

    return @{ Status = $code; Body = $body }
}

function ConvertFrom-JsonBody {
    param([string]$Text)

    if ([string]::IsNullOrWhiteSpace($Text)) { return $null }
    try { return $Text | ConvertFrom-Json } catch { return $null }
}

function Invoke-DrinksApi {
    param(
        [string] $Path,
        [string] $Method = 'Get',
        [string] $Body = ''
    )

    $uri = "$Site/wp-json/cffdr/v1$Path"
    $request = @{
        Uri         = $uri
        Method      = $Method
        Headers     = $headers
        TimeoutSec  = $TimeoutSec
        ErrorAction = 'Stop'
    }
    if ($Body) {
        $request.ContentType = 'application/json; charset=utf-8'
        $request.Body        = [Text.Encoding]::UTF8.GetBytes($Body)
    }

    try {
        return Invoke-RestMethod @request
    }
    catch {
        $detail = Get-ApiError $_
        if (-not $detail) { throw "Could not reach $uri - $($_.Exception.Message)" }

        $message = $detail.Body
        $parsed  = ConvertFrom-JsonBody $detail.Body
        if ($parsed -and $parsed.message) { $message = [string]$parsed.message }

        switch ($detail.Status) {
            401 { throw "WordPress rejected the credentials (401). Check the application password for '$Username'." }
            403 { throw "The user '$Username' is not allowed to do that (403). It must be an administrator." }
            404 {
                throw "The drinks endpoints were not found (404). Is the Catering & Drinks Reports plugin installed, active and up to date? $message"
            }
            default { throw "The drinks endpoint returned HTTP $($detail.Status). $message" }
        }
    }
}

$wanted = @(
    @{ Key = 'csv';        Name = 'awards-drinks-entries.csv' },
    @{ Key = 'xlsx';       Name = 'awards-drinks-entries.xlsx' },
    @{ Key = 'report';     Name = 'awards-drinks-report.html' },
    @{ Key = 'recent-csv'; Name = 'recent-drinks-additions.csv' },
    @{ Key = 'recent-xlsx';Name = 'recent-drinks-additions.xlsx' }
)

# ----------------------------------------------------------------- status ----

Write-Host ''
Write-Host 'Drinks report' -ForegroundColor Cyan

$status = Invoke-DrinksApi -Path '/status'
Write-Step ("Form {0}, excluded entries: {1}" -f $status.form_id, (($status.excluded -join ', ') -replace '^$', 'none'))

if ($status.last -and $status.last.time) {
    Write-Step ("Last refresh: {0} - {1} bookings, {2} drinks, GBP {3}" -f `
        $status.last.time, $status.last.bookings, $status.last.drinks, ('{0:N2}' -f [double]$status.last.value))
}

# ---------------------------------------------------------------- refresh ----

$payload = @{}
if ($FormId -gt 0) { $payload.form_id = $FormId }
if ($null -ne $ExcludeEntryIds) { $payload.exclude = ($ExcludeEntryIds -join ',') }

$body = $null
if ($payload.Count -gt 0) {
    $body = $payload | ConvertTo-Json -Compress
    Write-Step "Overrides: $body"
}

Write-Host ''
Write-Host 'Refreshing from WordPress...' -ForegroundColor Cyan

$summary = Invoke-DrinksApi -Path '/refresh' -Method Post -Body $body

Write-Host ''
Write-Host 'Result' -ForegroundColor Cyan
Write-Ok ("{0} bookings, {1} drinks across {2} order lines, GBP {3:N2}" -f `
    $summary.bookings, $summary.drinks, $summary.lines, [double]$summary.value)
Write-Step ("{0} entries read, {1} excluded, {2} paid" -f $summary.total, $summary.excluded, $summary.paid)
Write-Step ("Baseline: {0}" -f $(if ($summary.first_run) { 'first run - no changes listed' } else { "$($summary.new) new, $($summary.updated) updated, $($summary.removed) removed" }))

if ($summary.warnings -and $summary.warnings.Count -gt 0) {
    foreach ($warning in $summary.warnings) { Write-Warn2 "Warning: $warning" }
}

# -------------------------------------------------------------- downloads ----

Write-Host ''
Write-Host 'Downloading files...' -ForegroundColor Cyan

$failed = 0
foreach ($item in $wanted) {
    $url  = "$Site/wp-json/cffdr/v1/file/$($item.Key)"
    $dest = Join-Path $OutDir $item.Name
    $tmp  = "$dest.part"

    try {
        Invoke-WebRequest -Uri $url -Headers $headers -OutFile $tmp -UseBasicParsing -TimeoutSec $TimeoutSec | Out-Null

        if (Test-Path -LiteralPath $dest) {
            try { Remove-Item -LiteralPath $dest -Force }
            catch { throw "could not replace it (is it open in Excel?)" }
        }
        Move-Item -LiteralPath $tmp -Destination $dest -Force

        $size = (Get-Item -LiteralPath $dest).Length
        Write-Ok ("{0} ({1:N0} bytes)" -f $item.Name, $size)
    }
    catch {
        $failed++
        if (Test-Path -LiteralPath $tmp) { Remove-Item -LiteralPath $tmp -Force -ErrorAction SilentlyContinue }
        Write-Warn2 ("{0}: {1}" -f $item.Name, $_.Exception.Message)
    }
}

# ------------------------------------------------------------------ open ----

$report = Join-Path $OutDir 'awards-drinks-report.html'
if (-not $NoOpen -and (Test-Path -LiteralPath $report)) {
    Write-Step 'Opening the report...'
    Start-Process $report | Out-Null
}

Write-Host ''
if ($failed -gt 0) {
    Write-Warn2 "Finished with $failed file download(s) failed."
    exit 2
}

Write-Ok 'Drinks report refreshed.'
exit 0
