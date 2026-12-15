# Çalışma klasörüne veya mevcut kopyalara dokunmadan temiz kurulumu sına.
$ErrorActionPreference = 'Stop'
$source = Resolve-Path (Join-Path $PSScriptRoot '..')
$clone = Join-Path ([System.IO.Path]::GetTempPath()) ([guid]::NewGuid().ToString())
git clone --local $source $clone
if ($LASTEXITCODE -ne 0) { throw 'Klonlama başarısız.' }
Push-Location $clone
try {
    Copy-Item .env.example .env
    New-Item -ItemType File -Path database/database.sqlite | Out-Null
    composer install --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Composer kurulumu başarısız.' }
    php artisan key:generate
    if ($LASTEXITCODE -ne 0) { throw 'Anahtar oluşturulamadı.' }
    php artisan migrate --seed
    if ($LASTEXITCODE -ne 0) { throw 'Veritabanı kurulamadı.' }
    php artisan test
    if ($LASTEXITCODE -ne 0) { throw 'Testler başarısız.' }
} finally {
    Pop-Location
    Remove-Item -LiteralPath $clone -Recurse -Force
}
