@echo off
echo Creating storage symbolic links...

cd /d "%~dp0"

echo Creating id_files link...
if not exist "public\id_files" (
    mklink /D "public\id_files" "storage\app\public\id_files"
    if %errorlevel% equ 0 (
        echo id_files link created successfully
    ) else (
        echo Failed to create id_files link
    )
) else (
    echo id_files link already exists
)

echo Creating profile_images link...
if not exist "public\profile_images" (
    mklink /D "public\profile_images" "storage\app\public\profile_images"
    if %errorlevel% equ 0 (
        echo profile_images link created successfully
    ) else (
        echo Failed to create profile_images link
    )
) else (
    echo profile_images link already exists
)

echo.
echo Storage links setup complete!
echo.
echo You can now access files via:
echo - http://your-domain.com/id_files/filename.png
echo - http://your-domain.com/profile_images/filename.jpg
echo.
pause

