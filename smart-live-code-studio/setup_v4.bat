@echo off
cd /d "%~dp0"
where git >nul 2>&1 || echo Install Git for Windows for Git tools.
where ollama >nul 2>&1 || echo Install Ollama for local AI.
call setup.bat
