@echo off
cd /d "%~dp0"
call setup.bat
where docker
if errorlevel 1 echo Docker Desktop is optional and must be installed separately.
echo To enable isolated execution, run docker pull python:3.12-slim, docker pull node:22-slim, docker pull php:8.3-cli separately.
pause
