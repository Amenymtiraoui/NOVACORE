@echo off
REM ===========================================================================
REM  Musée de l'Humanité - demarrage du serveur local
REM  Double-cliquez sur ce fichier, puis ouvrez http://127.0.0.1:8000
REM ===========================================================================
setlocal enabledelayedexpansion

cd /d "%~dp0"

REM --- 1. Localiser PHP 8.2 dans WampServer -------------------------------
set "PHP_DIR="
for %%D in (C:\wamp64\bin\php\php8.2* C:\wamp64\bin\php\php8.*) do (
    if exist "%%~D\php.exe" (
        if not defined PHP_DIR set "PHP_DIR=%%~D"
    )
)

if not defined PHP_DIR (
    echo.
    echo [ERREUR] Aucun PHP 8.2+ trouve dans C:\wamp64\bin\php
    echo         Verifiez que WampServer est installe, ou ajustez ce script.
    echo.
    pause
    exit /b 1
)

set "PATH=%PHP_DIR%;C:\ProgramData\ComposerSetup\bin;%PATH%"
echo [OK] PHP utilise : %PHP_DIR%

php -r "echo '     PHP '.PHP_VERSION.PHP_EOL;"

REM --- 2. Verifier la base de donnees --------------------------------------
php bin/console about --no-interaction >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] Le noyau Symfony ne demarre pas. Verifiez .env.local et vendor/.
    pause
    exit /b 1
)

REM --- 3. Compiler les assets (AssetMapper, sans Node.js) -------------------
php bin/console asset-map:compile --no-interaction >nul 2>&1

REM --- 4. Demarrer le serveur ----------------------------------------------
echo.
echo ==========================================================
echo   Musée de l'Humanité  --  http://127.0.0.1:8000
echo   Arreter le serveur : Ctrl + C
echo ==========================================================
echo.

php -S 127.0.0.1:8000 -t public router.php

endlocal
