@echo off
cd /d "%~dp0"
call setup.bat
if errorlevel 1 exit /b 1
echo V6.1 setup complete. Restart Apache and refresh Studio.
