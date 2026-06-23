# Exporta o banco local (Docker) para importar no TiDB Cloud
# Uso: .\database\export-local.ps1

$container = "passivo-mysql-1"
$output = Join-Path $PSScriptRoot "passivo_data.sql"

Write-Host "Exportando banco passivo do container $container..."
docker exec $container mysqldump -u dbuser -pdbpassivo --no-tablespaces passivo | Out-File -FilePath $output -Encoding utf8

$sizeMb = [math]::Round((Get-Item $output).Length / 1MB, 2)
Write-Host "Export concluído: $output ($sizeMb MB)"
Write-Host ""
Write-Host "Próximo passo: importe este arquivo no TiDB Cloud (console SQL ou cliente MySQL)."
