# Exporta dados compatíveis com TiDB Cloud (sem LOCK TABLES, em partes pequenas)
# Uso: .\database\export-tidb.ps1

$container = "passivo-mysql-1"
$outDir = Join-Path $PSScriptRoot "tidb_chunks"
$batchSize = 200

if (-not (Test-Path $outDir)) {
    New-Item -ItemType Directory -Path $outDir | Out-Null
}

Get-ChildItem $outDir -Filter "*.sql" | Remove-Item -Force

Write-Host "Contando registros..."
$total = docker exec $container mysql -u dbuser -pdbpassivo -N -e "SELECT COUNT(*) FROM passivo.alunos;" 2>$null
$total = [int]$total.Trim()
Write-Host "Total de alunos: $total"

$offset = 0
$part = 1

while ($offset -lt $total) {
    $file = Join-Path $outDir ("alunos_part_{0:D3}.sql" -f $part)
    Write-Host "Gerando parte $part (offset $offset)..."

    $query = @"
SELECT CONCAT(
  '(',
  id, ',',
  QUOTE(IFNULL(nome,'')), ',',
  IF(data_nascimento IS NULL, 'NULL', QUOTE(data_nascimento)), ',',
  IF(numero_passivo IS NULL, 'NULL', numero_passivo), ',',
  IF(caixa IS NULL, 'NULL', caixa), ',',
  IF(matricula IS NULL, 'NULL', QUOTE(matricula)),
  ')'
)
FROM passivo.alunos
ORDER BY id
LIMIT $batchSize OFFSET $offset;
"@

    $rows = docker exec $container mysql -u dbuser -pdbpassivo -N -e $query 2>$null
    if (-not $rows) { break }

    $values = ($rows -split "`n" | Where-Object { $_.Trim() -ne "" }) -join ",`n"
    $sql = @"
USE passivo;

INSERT INTO alunos (id, nome, data_nascimento, numero_passivo, caixa, matricula) VALUES
$values;
"@

    $sql | Out-File -FilePath $file -Encoding utf8
    $offset += $batchSize
    $part++
}

$usuarioFile = Join-Path $outDir "usuario.sql"
@"
USE passivo;

INSERT INTO usuario (id, nome, usuario, senha) VALUES
(1, 'cef411', 'cef411', 'cef411')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
"@ | Out-File -FilePath $usuarioFile -Encoding utf8

$chunkCount = (Get-ChildItem $outDir -Filter "alunos_part_*.sql").Count
Write-Host ""
Write-Host "Concluído! $chunkCount arquivos em: $outDir"
Write-Host "Importe no TiDB Cloud SQL Editor, um arquivo por vez, na ordem:"
Write-Host "  1. alunos_part_001.sql"
Write-Host "  2. alunos_part_002.sql"
Write-Host "  ... (até o último)"
Write-Host "  Por último: usuario.sql (opcional, se já inseriu o usuário)"
