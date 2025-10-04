# Storage Links Setup

This directory contains scripts to create symbolic links for the `id_files` and `profile_images` directories, making them accessible via web URLs.

## What this does

Creates symbolic links in the `public` directory that point to:
- `storage/app/public/id_files` → `public/id_files`
- `storage/app/public/profile_images` → `public/profile_images`

This allows files to be accessed via URLs like:
- `http://your-domain.com/id_files/filename.png`
- `http://your-domain.com/profile_images/filename.jpg`

## How to run

### Option 1: Batch File (Windows)
1. Right-click on `create_storage_links.bat`
2. Select "Run as administrator"
3. Follow the prompts

### Option 2: PowerShell Script
1. Right-click on PowerShell and select "Run as administrator"
2. Navigate to the project directory: `cd "C:\Users\clair\Downloads\pals_system\pals_system"`
3. Run the script: `.\create_storage_links.ps1`

### Option 3: Manual Command Line
If you prefer to run commands manually:

```cmd
# Run as Administrator
cd "C:\Users\clair\Downloads\pals_system\pals_system"
mklink /D "public\id_files" "storage\app\public\id_files"
mklink /D "public\profile_images" "storage\app\public\profile_images"
```

## Important Notes

- **Administrator privileges are required** to create symbolic links on Windows
- The links will be created in the `public` directory
- If links already exist, the scripts will skip creating them
- Make sure the target directories exist in `storage/app/public/` before running

## Verification

After running the script, you should see:
- `public/id_files` (symbolic link)
- `public/profile_images` (symbolic link)

You can verify the links work by accessing files through your web browser using the URLs mentioned above.


