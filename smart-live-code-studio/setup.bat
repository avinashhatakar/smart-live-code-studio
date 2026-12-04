@echo off
cd /d "%~dp0"
where npm >nul 2>&1 || (echo Install Node.js LTS first. & pause & exit /b 1)
call npm install --ignore-scripts --no-audit --no-fund || (echo Monaco installation failed. & pause & exit /b 1)
xcopy "node_modules\monaco-editor\min" "vendor\monaco-editor\min\" /E /I /Y >nul
if errorlevel 1 (echo Copy failed. & pause & exit /b 1)
copy /Y "node_modules\jszip\dist\jszip.min.js" "vendor\jszip.min.js" >nul
if errorlevel 1 (echo JSZip copy failed. & pause & exit /b 1)
echo Monaco and JSZip installed. Start Apache in XAMPP and open http://localhost/smart-live-code-studio/
pause
