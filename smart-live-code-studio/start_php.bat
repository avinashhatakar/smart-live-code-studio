@echo off
cd /d "%~dp0"
set "STUDIO_WORKSPACE=%TEMP%\smart-studio-http"
if not exist "%STUDIO_WORKSPACE%" mkdir "%STUDIO_WORKSPACE%"
C:\xampp\php\php.exe -d memory_limit=64M -d max_execution_time=5 -d display_errors=1 -d allow_url_include=0 -d allow_url_fopen=0 -d disable_functions=exec,passthru,shell_exec,system,proc_open,popen,putenv,mail,dl,symlink,link -S 127.0.0.1:8765 router.php
pause
