#!/bin/bash
# Hospital Management System - Setup Tool Launcher
# For Linux/Mac users

echo "=========================================="
echo "Hospital Management System - Setup Tool"
echo "=========================================="
echo ""

# Check if Apache is running
echo "Checking Apache..."
curl -s http://localhost > /dev/null
if [ $? -eq 0 ]; then
    echo "✓ Apache: Running"
else
    echo "⚠ Apache: Not running or not responding"
    echo "Please ensure Apache is started"
fi

# Check if MySQL is running
echo "Checking MySQL..."
mysql -u root -e "SELECT 1" > /dev/null 2>&1
if [ $? -eq 0 ]; then
    echo "✓ MySQL: Running"
else
    echo "⚠ MySQL: Not running or not accessible"
    echo "Make sure MySQL is started and root user exists"
fi

echo ""
echo "Opening setup page..."
echo ""

# Determine which browser to use
if command -v xdg-open > /dev/null; then
    xdg-open http://localhost/Hospital/setup_database.php
elif command -v open > /dev/null; then
    open http://localhost/Hospital/setup_database.php
else
    echo "Please manually visit: http://localhost/Hospital/setup_database.php"
fi

echo "Setup page should open in your default browser"
echo "If not, visit: http://localhost/Hospital/setup_database.php"
