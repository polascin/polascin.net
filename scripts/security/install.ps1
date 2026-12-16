# Windows PowerShell 5.1. Install into the current user's cache only.
$ErrorActionPreference = 'Stop'
$root = Join-Path $HOME '.cache\polascin-sast'
[void][IO.Directory]::CreateDirectory($root)

function Install-ScanArchive {
    param([string]$Url, [string]$Hash, [string]$Directory, [string]$Check)
    $target = Join-Path $root $Directory
    if (Test-Path -LiteralPath $target) {
        if (!(Test-Path -LiteralPath (Join-Path $target $Check))) {
            throw "Incomplete installation in $target"
        }
        Write-Output "Already installed: $target"
        return
    }
    $stage = Join-Path $root ([guid]::NewGuid().ToString())
    [void][IO.Directory]::CreateDirectory($stage)
    $file = Join-Path $stage 'download'
    & curl.exe -fsSL --retry 2 -o $file $Url
    if ($LASTEXITCODE -ne 0 -or (Get-FileHash -LiteralPath $file -Algorithm SHA256).Hash -ne $Hash) {
        throw "Download or checksum failed: $Url"
    }
    $unpack = Join-Path $stage 'unpacked'
    [void][IO.Directory]::CreateDirectory($unpack)
    & tar.exe -xf $file -C $unpack
    if ($LASTEXITCODE -ne 0) { throw "Extraction failed: $Url" }
    if ($Directory -ne 'og') { $unpack = Join-Path $unpack $Directory }
    if (!(Test-Path -LiteralPath (Join-Path $unpack $Check))) { throw "Unexpected archive: $Url" }
    [IO.Directory]::Move($unpack, $target)
    Remove-Item -LiteralPath $file
    if ($Directory -ne 'og') { [IO.Directory]::Delete((Join-Path $stage 'unpacked')) }
    [IO.Directory]::Delete($stage)
}

Install-ScanArchive 'https://github.com/github/codeql-action/releases/download/codeql-bundle-v2.27.7/codeql-bundle-win64.tar.gz' '567208220678647fa65691b3b697beea6d942c3c751bb3719575a36222929c56' 'codeql' 'codeql.exe'
Install-ScanArchive 'https://github.com/opengrep/opengrep/releases/download/v2.2.0/opengrep_windows_x86.zip' '2e48572b683226f2ee4aa76dfc00e58118499e133a595c8bd2dd86c7aeac940c' 'og' 'opengrep.exe'
$revision = 'f1d2b562b414783763fd02a6ed2736eaed622efa'
Install-ScanArchive "https://codeload.github.com/opengrep/opengrep-rules/zip/$revision" '37fb7d5bb0972dab0d1e5f502e491b88503336d3bd3667d4627a2f699b8e9227' "opengrep-rules-$revision" 'php'
