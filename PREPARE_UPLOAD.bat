@echo off
echo ========================================
echo   CPanel Upload Prepare - CosmeticShop
echo ========================================
echo.
echo මුලින් npm run build කරලා තියෙනවද? (public/build folder)
echo.
powershell -ExecutionPolicy Bypass -File "%~dp0prepare-cpanel-upload.ps1"
echo.
pause
