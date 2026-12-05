@echo off
setlocal EnableExtensions

rem ===========================================================================
rem  Awards food menu report - one-click refresh
rem
rem  Double-click this file to tell WordPress to rebuild the food menu files,
rem  then download the five results into this Food menu report folder (or a
rem  subfolder of that name if the scripts live somewhere else):
rem      awards-food-menu-entries.csv
rem      awards-food-menu-entries.xlsx
rem      awards-food-menu-report.html
rem      recent-menu-additions.csv
rem      recent-menu-additions.xlsx
rem
rem  Optional arguments are passed straight to refresh-food-report.ps1, e.g.
rem      refresh-food-report.bat -NoOpen
rem      refresh-food-report.bat -ExcludeEntryIds 26,27
rem ===========================================================================

title Awards food menu report

set "SCRIPT=%~dp0refresh-food-report.ps1"

if not exist "%SCRIPT%" (
    echo.
    echo   ERROR: refresh-food-report.ps1 was not found next to this batch file.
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
