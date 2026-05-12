@echo off
REM Hospital Management System - Quick Setup Script
REM Run this file to open setup page in default browser

echo ========================================
echo Hospital Management System - Setup Tool
echo ========================================
echo.
echo Starting XAMPP services...
echo.

REM Start Apache (XAMPP)
echo Checking if Apache is running...
netstat -ano | findstr ":80" >nul
if %errorlevel% neq 0 (
    echo WARNING: Apache might not be running!
    echo Please start Apache in XAMPP Control Panel
    pause
) else (
    echo Apache: OK
)

REM Start MySQL
echo Checking if MySQL is running...
netstat -ano | findstr ":3306" >nul
if %errorlevel% neq 0 (
    echo WARNING: MySQL might not be running!
    echo Please start MySQL in XAMPP Control Panel
    pause
) else (
    echo MySQL: OK
)

echo.
echo Opening setup page in browser...
echo.
echo Waiting...

REM Wait a moment
timeout /t 2 /nobreak

REM Open setup page in default browser
start http://localhost/Hospital/setup_database.php

echo.
echo Browser should open shortly...
echo If it doesn't, manually visit: http://localhost/Hospital/setup_database.php
echo.
pause
