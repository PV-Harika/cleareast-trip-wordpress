@echo off
echo ========================================
echo ClearEast Trip - GitHub Setup Script
echo ========================================
echo.

echo Please follow these steps:
echo.
echo 1. Go to https://github.com and sign in
echo 2. Click the "+" icon and select "New repository"
echo 3. Name: cleareast-trip-wordpress
echo 4. Description: Modern WordPress website for ClearEast Trip
echo 5. Choose Public or Private
echo 6. DO NOT initialize with README (we already have one)
echo 7. Click "Create repository"
echo.
echo After creating the repository, GitHub will show you the URL.
echo Copy the URL and paste it below.
echo.

set /p REPO_URL="Enter your GitHub repository URL: "

if "%REPO_URL%"=="" (
    echo Error: No URL provided.
    pause
    exit /b 1
)

echo.
echo Adding remote repository...
git remote add origin %REPO_URL%

echo.
echo Pushing to GitHub...
git push -u origin master

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Your repository is now available at:
echo %REPO_URL%
echo.
echo You can now:
echo - View your code on GitHub
echo - Share the repository with others
echo - Set up automated deployments
echo.
pause
