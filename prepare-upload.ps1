<#
.SYNOPSIS
    Stages only changed/new files into _upload/ for easy drag-and-drop in FileZilla.
    Never copies .env, .git, uploads/, vendor/, node_modules/, or *.log.

.USAGE
    .\prepare-upload.ps1                # Copies files changed since last 'deployed' tag into _upload\
    .\prepare-upload.ps1 -MarkDeployed  # Marks current commit as 'deployed' after you finish uploading
#>
param(
    [switch]$MarkDeployed
)

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$outDir = Join-Path $root '_upload'

$excludePatterns = @(
    '^\.env($|\.)',
    '^\.git($|/)',
    '^\.gitignore$',
    '^_upload($|/)',
    '^uploads($|/)',
    '^vendor($|/)',
    '^assets/node_modules($|/)',
    '^prepare-upload\.ps1$',
    '\.log$'
)

function Should-Exclude($relPath) {
    foreach ($pat in $excludePatterns) {
        if ($relPath -match $pat) { return $true }
    }
    return $false
}

Push-Location $root
try {
    if ($MarkDeployed) {
        git tag -f deployed HEAD | Out-Null
        Write-Host "Marked current HEAD as 'deployed'. Future runs will only stage newer changes." -ForegroundColor Green
        return
    }

    # Determine base commit: 'deployed' tag if it exists, otherwise initial commit
    $hasTag = (git tag -l 'deployed') -eq 'deployed'
    if ($hasTag) {
        $baseRef = 'deployed'
    } else {
        $baseRef = (git rev-list --max-parents=0 HEAD | Select-Object -First 1)
    }

    # Collect modified/added/deleted tracked files since baseRef + untracked files
    $diffLines = git diff --name-status $baseRef
    $untracked = git ls-files --others --exclude-standard

    $toUpload = New-Object System.Collections.Generic.HashSet[string]
    $toDelete = New-Object System.Collections.Generic.List[string]

    foreach ($line in $diffLines) {
        if ([string]::IsNullOrWhiteSpace($line)) { continue }
        $parts = $line -split "`t"
        $status = $parts[0]
        $file = if ($status -like 'R*' -and $parts.Length -ge 3) { $parts[2] } else { $parts[1] }
        $file = $file.Trim('"')
        if (Should-Exclude $file) { continue }

        if ($status -eq 'D') {
            $toDelete.Add($file)
        } else {
            [void]$toUpload.Add($file)
        }
    }

    foreach ($file in $untracked) {
        $file = $file.Trim('"')
        if (-not [string]::IsNullOrWhiteSpace($file) -and -not (Should-Exclude $file)) {
            [void]$toUpload.Add($file)
        }
    }

    if (Test-Path $outDir) {
        Remove-Item -LiteralPath $outDir -Recurse -Force
    }
    New-Item -ItemType Directory -Path $outDir | Out-Null

    $sortedUpload = $toUpload | Sort-Object
    foreach ($rel in $sortedUpload) {
        $src = Join-Path $root $rel
        if (Test-Path -LiteralPath $src) {
            $dst = Join-Path $outDir $rel
            $dstParent = Split-Path -Parent $dst
            if (-not (Test-Path -LiteralPath $dstParent)) {
                New-Item -ItemType Directory -Path $dstParent -Force | Out-Null
            }
            Copy-Item -LiteralPath $src -Destination $dst -Force
        }
    }

    Write-Host ""
    Write-Host "=== Ready for FileZilla ===" -ForegroundColor Cyan
    Write-Host "Staged $($sortedUpload.Count) file(s) in: $outDir" -ForegroundColor Green
    foreach ($rel in $sortedUpload) {
        Write-Host "  [UPLOAD] $rel"
    }

    if ($toDelete.Count -gt 0) {
        Write-Host ""
        Write-Host "Delete these old files on the server (if present):" -ForegroundColor Yellow
        foreach ($rel in ($toDelete | Sort-Object)) {
            Write-Host "  [DELETE] $rel" -ForegroundColor Yellow
        }
    }

    Write-Host ""
    Write-Host "Next steps:" -ForegroundColor Cyan
    Write-Host "  1. Open '_upload' on the left side of FileZilla and your web root on the right."
    Write-Host "  2. Select all inside '_upload' -> Upload."
    Write-Host "  3. After uploading, run: .\prepare-upload.ps1 -MarkDeployed"
}
finally {
    Pop-Location
}
