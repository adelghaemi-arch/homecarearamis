@echo off
setlocal
set "SCRIPT=%~dp0taxonomy-inventory-windows.ps1"
if not exist "%SCRIPT%" (
  echo Missing companion file: taxonomy-inventory-windows.ps1
  echo Keep both files in the same folder.
  pause
  exit /b 1
)
powershell.exe -NoLogo -NoProfile -ExecutionPolicy Bypass -File "%SCRIPT%"
set "RESULT=%ERRORLEVEL%"
if not "%RESULT%"=="0" echo Inventory export failed. See the message above.
pause
exit /b %RESULT%
