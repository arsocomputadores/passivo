# Importa todos os chunks SQL no TiDB Cloud via cliente MySQL
# Uso: .\database\import-tidb.ps1 -Host "gateway01.xxx.tidbcloud.com" -User "xxx.root" -Password "SUA_SENHA"

param(
    [Parameter(Mandatory = $true)]
    [string]$Host,

    [string]$Port = "4000",
    [string]$Database = "passivo",
    [Parameter(Mandatory = $true)]
    [string]$User,
    [Parameter(Mandatory = $true)]
    [string]$Password
)

$chunksDir = Join-Path $PSScriptRoot "tidb_chunks"
if (-not (Test-Path $chunksDir)) {
    Write-Host "Pasta tidb_chunks não encontrada. Execute primeiro: .\database\export-tidb.ps1"
    exit 1
}

$mysql = Get-Command mysql -ErrorAction SilentlyContinue
if (-not $mysql) {
    Write-Host "Cliente 'mysql' não encontrado."
    Write-Host "Instale MySQL Shell ou use a importação via CSV (database/alunos.csv)."
    exit 1
}

$files = Get-ChildItem $chunksDir -Filter "alunos_part_*.sql" | Sort-Object Name
Write-Host "Importando $($files.Count) arquivos para $Host..."

foreach ($file in $files) {
    Write-Host "  -> $($file.Name)"
    Get-Content $file.FullName -Raw | mysql -h $Host -P $Port -u $User -p$Password --ssl-mode=REQUIRED $Database
    if ($LASTEXITCODE -ne 0) {
        Write-Host "Erro ao importar $($file.Name). Verifique host, senha e se o banco/tabelas existem."
        exit 1
    }
}

Write-Host "Importação concluída!"
