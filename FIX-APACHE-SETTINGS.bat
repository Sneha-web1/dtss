@echo off
setlocal enabledelayedexpansion
title DTSS / SISCO - Apache Clean URL Fixer

echo ============================================================
echo  This tool fixes the "Not Found" clean-URL error by
echo  enabling mod_rewrite and AllowOverride All in XAMPP.
echo ============================================================
echo.

set "HTTPD=C:\xampp\apache\conf\httpd.conf"

if not exist "%HTTPD%" (
    echo [!] Could not find %HTTPD%
    echo     If your XAMPP is installed somewhere else, edit this
    echo     script and change the HTTPD path at the top, or send
    echo     your actual path back to be told what to change.
    pause
    exit /b 1
)

echo [*] Found httpd.conf at %HTTPD%
echo [*] Making a backup copy as httpd.conf.bak_dtssfix ...
copy /Y "%HTTPD%" "%HTTPD%.bak_dtssfix" >nul

echo [*] Enabling mod_rewrite and AllowOverride All ...

powershell -NoProfile -Command ^
  "$p = '%HTTPD%';" ^
  "$c = Get-Content -Raw $p;" ^
  "$c = $c -replace '#\s*LoadModule rewrite_module modules/mod_rewrite.so', 'LoadModule rewrite_module modules/mod_rewrite.so';" ^
  "$c = $c -replace '(?ms)(<Directory \"C:/xampp/htdocs\">.*?)AllowOverride\s+None', '$1AllowOverride All';" ^
  "Set-Content -NoNewline $p $c"

echo [*] Done editing config.
echo.
echo [*] Restarting Apache ...

"C:\xampp\apache_stop.bat" >nul 2>&1
timeout /t 2 >nul
"C:\xampp\apache_start.bat" >nul 2>&1

echo.
echo ============================================================
echo  If Apache didn't restart automatically, open the XAMPP
echo  Control Panel and click Stop then Start next to Apache.
echo.
echo  Then test:
echo  http://localhost/Neural/aditya-SISCO-record/SISCO-full-2026-12-03/dtss/engineering-services
echo ============================================================
pause
