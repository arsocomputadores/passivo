<?php
<<<<<<< HEAD
session_start();
require_once './db_connection.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit();
}

=======
require_once './auth.php';
require_login();
require_once './db_connection.php';

>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)
$duplicados = [];
$passivosDuplicados = [];
$consultaExecutada = false;
$erroConsulta = '';
$tipoRelatorio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'buscar_duplicados') {
    $consultaExecutada = true;
    $tipoRelatorio = 'nomes';

    try {
        $sql = "
            SELECT
                a.id,
                a.nome,
                a.data_nascimento,
                a.numero_passivo,
                dup.nome_normalizado,
                dup.total_duplicados
            FROM alunos a
            INNER JOIN (
                SELECT
                    UPPER(TRIM(nome)) AS nome_normalizado,
                    COUNT(*) AS total_duplicados
                FROM alunos
                WHERE nome IS NOT NULL
                  AND TRIM(nome) <> ''
                GROUP BY UPPER(TRIM(nome))
                HAVING COUNT(*) > 1
            ) dup ON UPPER(TRIM(a.nome)) = dup.nome_normalizado
            ORDER BY dup.nome_normalizado ASC, a.nome ASC, a.data_nascimento ASC, a.id ASC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $duplicados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $erroConsulta = 'Erro ao consultar duplicados: ' . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'buscar_passivos_duplicados') {
    $consultaExecutada = true;
    $tipoRelatorio = 'passivos';

    try {
        $sqlPassivos = "
            SELECT
                a.id,
                a.nome,
                a.data_nascimento,
                a.numero_passivo,
                dup.total_duplicados
            FROM alunos a
            INNER JOIN (
                SELECT
                    numero_passivo,
                    COUNT(*) AS total_duplicados
                FROM alunos
                WHERE numero_passivo IS NOT NULL
                  AND TRIM(CAST(numero_passivo AS CHAR)) <> ''
                GROUP BY numero_passivo
                HAVING COUNT(*) > 1
            ) dup ON a.numero_passivo = dup.numero_passivo
            ORDER BY a.numero_passivo ASC, a.nome ASC, a.data_nascimento ASC, a.id ASC
        ";

        $stmtPassivos = $conn->prepare($sqlPassivos);
        $stmtPassivos->execute();
        $passivosDuplicados = $stmtPassivos->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $erroConsulta = 'Erro ao consultar passivos duplicados: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Consulta Passivo CEF 411</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --glass-bg: rgba(255, 255, 255, 0.92);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
            color: var(--text-main);
            min-height: 100vh;
            background-image:
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(14, 165, 233, 0.15) 0px, transparent 50%);
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            padding: 2rem;
        }

        .card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), #0ea5e9);
            color: #fff;
            padding: 2rem;
        }

        .card-header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.25rem;
        }

        .card-header p {
            opacity: 0.9;
        }

        .card-body {
            padding: 2rem;
        }

        .actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .btn {
            border: none;
            border-radius: 14px;
            padding: 0.9rem 1.3rem;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-secondary {
            background: var(--secondary);
            color: #fff;
        }

        @media print {
            .actions,
            .btn,
            .card-header {
                display: none !important;
            }
            body {
                background: #fff;
                color: #000;
            }
            .container,
            .card,
            .card-body {
                box-shadow: none;
                background: transparent;
                border: none;
            }
        }

        .alert {
            border-radius: 12px;
            padding: 0.9rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            text-align: left;
            padding: 0.85rem 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: #f8fafc;
            font-size: 0.82rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .birth-badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-size: 0.78rem;
            font-weight: 600;
            margin-left: 0.45rem;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-cog"></i> Configurações</h1>
                <p>Ferramentas administrativas do sistema.</p>
            </div>
            <div class="card-body">
                <form method="POST" action="config.php">
                    <div class="actions">
                        <button type="submit" name="acao" value="buscar_duplicados" class="btn btn-primary">
                            <i class="fas fa-clone"></i> Localizar nomes duplicados
                        </button>
                        <button type="submit" name="acao" value="buscar_passivos_duplicados" class="btn btn-primary">
                            <i class="fas fa-copy"></i> Localizar números de passivo duplicados
                        </button>
                        <a href="home.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </form>

                <?php if (!empty($erroConsulta)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($erroConsulta); ?></div>
                <?php elseif ($consultaExecutada && $tipoRelatorio === 'nomes'): ?>
                    <?php if (empty($duplicados)): ?>
                        <div class="alert alert-success">
                            Nenhum nome duplicado foi encontrado na tabela de alunos.
                        </div>
                    <?php else: ?>
                        <?php
                            $paletaCoresDatas = [
                                ['bg' => '#e0f2fe', 'text' => '#075985', 'border' => '#7dd3fc'],
                                ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#86efac'],
                                ['bg' => '#fef3c7', 'text' => '#92400e', 'border' => '#fcd34d'],
                                ['bg' => '#fce7f3', 'text' => '#9d174d', 'border' => '#f9a8d4'],
                                ['bg' => '#ede9fe', 'text' => '#5b21b6', 'border' => '#c4b5fd'],
                                ['bg' => '#fee2e2', 'text' => '#991b1b', 'border' => '#fca5a5'],
                                ['bg' => '#cffafe', 'text' => '#155e75', 'border' => '#67e8f9']
                            ];

                            $gruposNomes = [];
                            foreach ($duplicados as $linhaDup) {
                                $chave = $linhaDup['nome_normalizado'];
                                if (!isset($gruposNomes[$chave])) {
                                    $gruposNomes[$chave] = [
                                        'total' => (int) $linhaDup['total_duplicados'],
                                        'datas' => [],
                                        'cores_por_data' => []
                                    ];
                                }
                                $dataRaw = trim((string) ($linhaDup['data_nascimento'] ?? ''));
                                if ($dataRaw !== '') {
                                    $gruposNomes[$chave]['datas'][$dataRaw] = true;
                                }
                            }

                            foreach ($gruposNomes as $nomeNormalizado => $dadosGrupo) {
                                $datasOrdenadas = array_keys($dadosGrupo['datas']);
                                sort($datasOrdenadas);

                                foreach ($datasOrdenadas as $indiceData => $dataGrupo) {
                                    $corDaData = $paletaCoresDatas[$indiceData % count($paletaCoresDatas)];
                                    $gruposNomes[$nomeNormalizado]['cores_por_data'][$dataGrupo] = $corDaData;
                                }
                            }
                        ?>
                        <?php
                            $linhasDuplicidadeReal = [];
                            $linhasHomonimos = [];
                            foreach ($duplicados as $linha) {
                                $qtdDatasDistintas = isset($gruposNomes[$linha['nome_normalizado']]['datas'])
                                    ? count($gruposNomes[$linha['nome_normalizado']]['datas'])
                                    : 0;

                                if ($qtdDatasDistintas > 1) {
                                    $linhasHomonimos[] = $linha;
                                } else {
                                    $linhasDuplicidadeReal[] = $linha;
                                }
                            }
                        ?>
                        <div class="alert alert-success">
                            Foram encontrados <?php echo count($gruposNomes); ?> nome(s) com duplicidade.
                            O resultado foi separado em possíveis duplicados e possíveis homônimos.
                        </div>
                        <div class="actions">
                            <button type="button" class="btn btn-secondary" onclick="window.print()">
                                <i class="fas fa-print"></i> Imprimir relatório de nomes
                            </button>
                        </div>
                        <h3 style="margin: 1rem 0 0.5rem; color: var(--text-main);">Possíveis duplicados</h3>
                        <?php if (empty($linhasDuplicidadeReal)): ?>
                            <div class="alert alert-success">
                                Nenhum possível duplicado foi identificado nesta consulta.
                            </div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Data de Nascimento</th>
                                        <th>Número do Passivo</th>
                                        <th>Ocorrências do Nome</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($linhasDuplicidadeReal as $linha): ?>
                                        <?php
                                            $dataNascimentoExibicao = '-';
                                            if (!empty($linha['data_nascimento'])) {
                                                try {
                                                    $dataObj = new DateTime($linha['data_nascimento']);
                                                    $dataNascimentoExibicao = $dataObj->format('d/m/Y');
                                                } catch (Exception $e) {
                                                    $dataNascimentoExibicao = htmlspecialchars((string) $linha['data_nascimento']);
                                                }
                                            }

                                            $corLinha = ['bg' => 'transparent', 'text' => 'inherit', 'border' => 'transparent'];
                                            $dataRawLinha = trim((string) ($linha['data_nascimento'] ?? ''));
                                            if ($dataRawLinha !== '' && isset($gruposNomes[$linha['nome_normalizado']]['cores_por_data'][$dataRawLinha])) {
                                                $corLinha = $gruposNomes[$linha['nome_normalizado']]['cores_por_data'][$dataRawLinha];
                                            }
                                        ?>
                                        <tr style="background: <?php echo $corLinha['bg']; ?>;">
                                            <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                            <td style="color: <?php echo $corLinha['text']; ?>; font-weight: 600;">
                                                <?php echo $dataNascimentoExibicao; ?>
                                                <?php if ($dataRawLinha !== ''): ?>
                                                    <span class="birth-badge" style="background: <?php echo $corLinha['bg']; ?>; border-color: <?php echo $corLinha['border']; ?>; color: <?php echo $corLinha['text']; ?>;">
                                                        mesmo grupo de data
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo isset($linha['numero_passivo']) && $linha['numero_passivo'] !== null && $linha['numero_passivo'] !== ''
                                                        ? number_format((float) $linha['numero_passivo'], 0, '', '.')
                                                        : '-';
                                                ?>
                                            </td>
                                            <td><?php echo (int) $linha['total_duplicados']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                        <h3 style="margin: 1.2rem 0 0.5rem; color: var(--text-main);">Possíveis homônimos</h3>
                        <?php if (empty($linhasHomonimos)): ?>
                            <div class="alert alert-success">
                                Nenhum possível homônimo foi identificado nesta consulta.
                            </div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Data de Nascimento</th>
                                        <th>Número do Passivo</th>
                                        <th>Ocorrências do Nome</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($linhasHomonimos as $linha): ?>
                                        <?php
                                            $dataNascimentoExibicao = '-';
                                            if (!empty($linha['data_nascimento'])) {
                                                try {
                                                    $dataObj = new DateTime($linha['data_nascimento']);
                                                    $dataNascimentoExibicao = $dataObj->format('d/m/Y');
                                                } catch (Exception $e) {
                                                    $dataNascimentoExibicao = htmlspecialchars((string) $linha['data_nascimento']);
                                                }
                                            }

                                            $corLinha = ['bg' => 'transparent', 'text' => 'inherit', 'border' => 'transparent'];
                                            $dataRawLinha = trim((string) ($linha['data_nascimento'] ?? ''));
                                            if ($dataRawLinha !== '' && isset($gruposNomes[$linha['nome_normalizado']]['cores_por_data'][$dataRawLinha])) {
                                                $corLinha = $gruposNomes[$linha['nome_normalizado']]['cores_por_data'][$dataRawLinha];
                                            }
                                        ?>
                                        <tr style="background: <?php echo $corLinha['bg']; ?>;">
                                            <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                            <td style="color: <?php echo $corLinha['text']; ?>; font-weight: 600;">
                                                <?php echo $dataNascimentoExibicao; ?>
                                                <?php if ($dataRawLinha !== ''): ?>
                                                    <span class="birth-badge" style="background: <?php echo $corLinha['bg']; ?>; border-color: <?php echo $corLinha['border']; ?>; color: <?php echo $corLinha['text']; ?>;">
                                                        mesmo grupo de data
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo isset($linha['numero_passivo']) && $linha['numero_passivo'] !== null && $linha['numero_passivo'] !== ''
                                                        ? number_format((float) $linha['numero_passivo'], 0, '', '.')
                                                        : '-';
                                                ?>
                                            </td>
                                            <td><?php echo (int) $linha['total_duplicados']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php elseif ($consultaExecutada && $tipoRelatorio === 'passivos'): ?>
                    <?php if (empty($passivosDuplicados)): ?>
                        <div class="alert alert-success">
                            Nenhum número de passivo duplicado foi encontrado na tabela de alunos.
                        </div>
                    <?php else: ?>
                        <?php
                            $gruposPassivos = [];
                            foreach ($passivosDuplicados as $linhaPassivo) {
                                $chavePassivo = (string) $linhaPassivo['numero_passivo'];
                                if (!isset($gruposPassivos[$chavePassivo])) {
                                    $gruposPassivos[$chavePassivo] = [
                                        'total' => (int) $linhaPassivo['total_duplicados']
                                    ];
                                }
                            }
                        ?>
                        <div class="alert alert-success">
                            Foram encontrados <?php echo count($gruposPassivos); ?> número(s) de passivo com duplicidade.
                            Use esta lista para localizar e remover duplicações indevidas.
                        </div>
                        <div class="actions">
                            <button type="button" class="btn btn-secondary" onclick="window.print()">
                                <i class="fas fa-print"></i> Imprimir relatório de passivos
                            </button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Número do Passivo</th>
                                    <th>Nome</th>
                                    <th>Data de Nascimento</th>
                                    <th>Ocorrências do Passivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($passivosDuplicados as $linha): ?>
                                    <?php
                                        $dataNascimentoExibicao = '-';
                                        if (!empty($linha['data_nascimento'])) {
                                            try {
                                                $dataObj = new DateTime($linha['data_nascimento']);
                                                $dataNascimentoExibicao = $dataObj->format('d/m/Y');
                                            } catch (Exception $e) {
                                                $dataNascimentoExibicao = htmlspecialchars((string) $linha['data_nascimento']);
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <?php
                                                echo isset($linha['numero_passivo']) && $linha['numero_passivo'] !== null && $linha['numero_passivo'] !== ''
                                                    ? number_format((float) $linha['numero_passivo'], 0, '', '.')
                                                    : '-';
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                                        <td><?php echo $dataNascimentoExibicao; ?></td>
                                        <td><?php echo (int) $linha['total_duplicados']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
