@echo off
setlocal EnableExtensions

rem ===========================================================================
rem  Awards drinks report - one-click refresh
rem
rem  Double-click this file to tell WordPress to rebuild the drinks files,
rem  then download the five results into this Drinks report folder (or a
rem  subfolder of that name if the scripts live somewhere else):
rem      awards-drinks-entries.csv
rem      awards-drinks-entries.xlsx
rem      awards-drinks-report.html
rem      recent-drinks-additions.csv
rem      recent-drinks-additions.xlsx
rem
rem  Optional arguments are passed straight to refresh-drinks-report.ps1, e.g.
rem      refresh-drinks-report.bat -NoOpen
rem      refresh-drinks-report.bat -ExcludeEntryIds 26,27
rem ===========================================================================

title Awards drinks report

set "SCRIPT=%~dp0refresh-drinks-report.ps1"

if not exist "%SCRIPT%" (
    echo.
    echo   ERROR: refresh-drinks-report.ps1 was not found next to this batch file.
    echo   Expected: "%SCRIPT%"
    echo.
    pause
    exit /b 1
)

powershell -NoProfile -ExecutionPolicy Bypass -File "%SCRIPT%" %*
set "RC=%ERRORLEVEL%"

echo.
if not "%RC%"=="0" (
    echo   Finished with errors ^(exit code %RC%^).
) else (
    echo   Finished successfully.
)
echo.
pause
exit /b %RC%
