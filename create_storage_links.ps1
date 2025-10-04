# PowerShell script to create storage symbolic links
Write-Host "Creating storage symbolic links..." -ForegroundColor Green

# Change to script directory
Set-Location $PSScriptRoot

# Create id_files link
Write-Host "Creating id_files link..." -ForegroundColor Yellow
if (-not (Test-Path "public\id_files")) {
    try {
        New-Item -ItemType SymbolicLink -Path "public\id_files" -Target "storage\app\public\id_files"
        Write-Host "id_files link created successfully" -ForegroundColor Green
    }
    catch {
        Write-Host "Failed to create id_files link: $($_.Exception.Message)" -ForegroundColor Red
    }
} else {
    Write-Host "id_files link already exists" -ForegroundColor Blue
}

# Create profile_images link
Write-Host "Creating profile_images link..." -ForegroundColor Yellow
if (-not (Test-Path "public\profile_images")) {
    try {
        New-Item -ItemType SymbolicLink -Path "public\profile_images" -Target "storage\app\public\profile_images"
        Write-Host "profile_images link created successfully" -ForegroundColor Green
    }
    catch {
        Write-Host "Failed to create profile_images link: $($_.Exception.Message)" -ForegroundColor Red
    }
} else {
    Write-Host "profile_images link already exists" -ForegroundColor Blue
}

Write-Host ""
Write-Host "Storage links setup complete!" -ForegroundColor Green
Write-Host ""
Write-Host "You can now access files via:" -ForegroundColor Cyan
Write-Host "- http://your-domain.com/id_files/filename.png" -ForegroundColor White
Write-Host "- http://your-domain.com/profile_images/filename.jpg" -ForegroundColor White
Write-Host ""
Read-Host "Press Enter to continue"

