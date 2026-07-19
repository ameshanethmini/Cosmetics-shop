# =============================================================================
# CPanel Upload Prepare Script - CosmeticShop.lk
# Upload කරන්න ඕනේ files මුල්ගත කරලා ZIP එකක් සාදන script එක
# =============================================================================

$ErrorActionPreference = "Stop"
$projectRoot = $PSScriptRoot
$outputFolder = Join-Path $projectRoot "cpanel_upload"
$zipName = "cosmeticsshop_cpanel_upload.zip"

Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  CPanel Upload Prepare - CosmeticShop.lk" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Check if public/build exists (npm run build done?)
$buildPath = Join-Path $projectRoot "public\build"
if (-not (Test-Path $buildPath)) {
    Write-Host "WARNING: public/build folder එක නොපෙනෙනවා!" -ForegroundColor Yellow
    Write-Host "මුලින් 'npm run build' run කරන්න: npm run build" -ForegroundColor Yellow
    $continue = Read-Host "තවමත් continue කරන්නද? (y/n)"
    if ($continue -ne "y") { exit }
} else {
    Write-Host "[OK] public/build folder එක තියෙනවා" -ForegroundColor Green
}

# Step 2: Clean/Create output folder
if (Test-Path $outputFolder) {
    Remove-Item -Path $outputFolder -Recurse -Force
}
New-Item -ItemType Directory -Path $outputFolder | Out-Null
Write-Host "[OK] Output folder සාදන ලදී: cpanel_upload\" -ForegroundColor Green

# Step 3: Copy required folders
$foldersToCopy = @("app", "bootstrap", "config", "database", "public", "resources", "routes")

foreach ($folder in $foldersToCopy) {
    $src = Join-Path $projectRoot $folder
    if (Test-Path $src) {
        $dest = Join-Path $outputFolder $folder
        Copy-Item -Path $src -Destination $dest -Recurse -Force
        Write-Host "  + $folder/" -ForegroundColor Gray
    }
}

# Copy storage (structure only - exclude compiled views)
$storageSrc = Join-Path $projectRoot "storage"
$storageDest = Join-Path $outputFolder "storage"
if (Test-Path $storageSrc) {
    Copy-Item -Path $storageSrc -Destination $storageDest -Recurse -Force
    # Remove compiled view files
    $viewsPath = Join-Path $storageDest "framework\views"
    if (Test-Path $viewsPath) {
        Get-ChildItem -Path $viewsPath -Filter "*.php" -ErrorAction SilentlyContinue | Remove-Item -Force
    }
    Write-Host "  + storage/" -ForegroundColor Gray
}

# Copy vendor if exists
$vendorSrc = Join-Path $projectRoot "vendor"
if (Test-Path $vendorSrc) {
    Write-Host "  + vendor/ (copy කරන්න කල් යයි...)" -ForegroundColor Gray
    Copy-Item -Path $vendorSrc -Destination (Join-Path $outputFolder "vendor") -Recurse -Force
} else {
    Write-Host "  ! vendor/ නැහැ - cPanel එකේ composer install run කරන්න" -ForegroundColor Yellow
}

# Copy root files
$rootFiles = @("artisan", "composer.json", "composer.lock")
foreach ($file in $rootFiles) {
    $src = Join-Path $projectRoot $file
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination (Join-Path $outputFolder $file) -Force
        Write-Host "  + $file" -ForegroundColor Gray
    }
}

# Copy .env.example as reference (user renames to .env on server)
$envExample = Join-Path $projectRoot ".env.example"
if (Test-Path $envExample) {
    Copy-Item -Path $envExample -Destination (Join-Path $outputFolder ".env.example") -Force
    Write-Host "  + .env.example (server එකේ .env කරලා edit කරන්න)" -ForegroundColor Gray
}

# Copy upload list
Copy-Item -Path (Join-Path $projectRoot "CPANEL_UPLOAD_LIST.txt") -Destination (Join-Path $outputFolder "CPANEL_UPLOAD_LIST.txt") -Force -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "[OK] මුළු files copy කර අවසන්!" -ForegroundColor Green

# Step 4: Create ZIP
$zipPath = Join-Path $projectRoot $zipName
if (Test-Path $zipPath) { Remove-Item $zipPath -Force }
Compress-Archive -Path "$outputFolder\*" -DestinationPath $zipPath -Force
Write-Host "[OK] ZIP file සාදන ලදී: $zipName" -ForegroundColor Green

# Summary
Write-Host ""
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  සාර්ථකයි!" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "cPanel එකට හරි විදියට add කරන්න CPANEL_DEPLOY.md බලන්න!" -ForegroundColor Yellow
Write-Host ""
Write-Host "කෙටියෙන්:" -ForegroundColor White
Write-Host "1. cPanel එකට $zipName upload කරලා extract කරන්න (home යටේ)" -ForegroundColor Gray
Write-Host "2. Domains -> ඔයාගේ domain -> Document Root = extract කළ folder/public" -ForegroundColor Gray
Write-Host "3. .env හදන්න (APP_URL, DB_*), php artisan key:generate, storage:link, migrate" -ForegroundColor Gray
Write-Host ""
