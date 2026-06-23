<?php
require_once './auth.php';
require_login();
require_once './db_connection.php';

$result = [];

if (isset($_POST['submit'])) {
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';
    $data_nascimento = isset($_POST['data_nascimento']) ? $_POST['data_nascimento'] : '';

    $query = "SELECT * FROM alunos WHERE nome LIKE :nome";
    $params = [':nome' => "%$nome%"];

    if (!empty($data_nascimento)) {
        $data_nascimento_formatada = DateTime::createFromFormat('d/m/Y', $data_nascimento);
        if ($data_nascimento_formatada) {
            $query .= " OR data_nascimento = :data_nascimento";
            $params[':data_nascimento'] = $data_nascimento_formatada->format('Y-m-d');
        }
    }

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados da Pesquisa - CEF 411</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles_modern.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .search-header {
            background: linear-gradient(135deg, #6366f1 0%, #0ea5e9 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .search-header h1 {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .search-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            font-size: 1.1rem;
        }

        .results-container {
            position: relative;
            z-index: 2;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .result-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .result-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .result-card-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 1.25rem;
        }

        .result-card-header h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .result-card-header small {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .result-card-body {
            padding: 1.25rem;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .info-icon {
            color: var(--primary);
            min-width: 20px;
            margin-top: 0.125rem;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-weight: 500;
            color: var(--text-primary);
        }

        .result-card-footer {
            padding: 1rem 1.25rem;
            background: var(--surface-secondary);
            border-top: 1px solid var(--border);
            display: flex;
            gap: 0.75rem;
        }

        .result-card-footer a {
            flex: 1;
            text-align: center;
            padding: 0.65rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .result-card-footer .btn-edit {
            background: var(--primary);
            color: white;
        }

        .result-card-footer .btn-edit:hover {
            background: var(--primary-dark);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h2 {
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }

        .result-count {
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-lg);
            color: white;
            text-align: center;
            font-weight: 500;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="search-header">
            <h1><i class="fas fa-search"></i> Resultados da Pesquisa</h1>
            <p><?php echo empty($result) ? 'Nenhum resultado encontrado' : count($result) . ' aluno(s) encontrado(s)'; ?></p>
        </div>

        <div class="results-container">
            <?php if (!empty($result)): ?>
                <div class="result-count">
                    <i class="fas fa-info-circle"></i> <?php echo count($result); ?> resultado(s) encontrado(s)
                </div>

                <div class="results-grid">
                    <?php foreach ($result as $row): ?>
                        <div class="result-card">
                            <div class="result-card-header">
                                <h3>
                                    <span><?php echo htmlspecialchars($row['nome']); ?></span>
                                    <span class="badge badge-primary">ID: <?php echo $row['id']; ?></span>
                                </h3>
                                <small>
                                    <i class="fas fa-id-card"></i> 
                                    Passivo: <?php echo number_format((float) $row['numero_passivo'], 0, '', '.'); ?>
                                </small>
                            </div>
                            <div class="result-card-body">
                                <div class="info-row">
                                    <i class="fas fa-calendar-alt info-icon"></i>
                                    <div class="info-content">
                                        <div class="info-label">Data de Nascimento</div>
                                        <div class="info-value">
                                            <?php 
                                                if (!empty($row['data_nascimento'])) {
                                                    $date = DateTime::createFromFormat('Y-m-d', $row['data_nascimento']);
                                                    echo $date ? $date->format('d/m/Y') : $row['data_nascimento'];
                                                } else {
                                                    echo '-';
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!empty($row['caixa'])): ?>
                                    <div class="info-row">
                                        <i class="fas fa-box info-icon"></i>
                                        <div class="info-content">
                                            <div class="info-label">Caixa</div>
                                            <div class="info-value"><?php echo htmlspecialchars($row['caixa']); ?></div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($row['matricula'])): ?>
                                    <div class="info-row">
                                        <i class="fas fa-ticket-alt info-icon"></i>
                                        <div class="info-content">
                                            <div class="info-label">Matrícula</div>
                                            <div class="info-value"><?php echo htmlspecialchars($row['matricula']); ?></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="result-card-footer">
                                <a href="./form.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card card-glass">
                    <div class="card-body">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h2>Nenhum resultado encontrado</h2>
                            <p>Tente refinar seus critérios de pesquisa e tente novamente</p>
                            <a href="home.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Voltar para Busca
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
                            <span class="value">
                                <?php 
                                $data_nascimento = new DateTime($row['data_nascimento']);
                                echo $data_nascimento->format('d/m/Y'); 
                                ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="label">Nº Passivo:</span>
                            <span class="value">
                                <?php echo number_format($row['numero_passivo'], 0, '', '.'); ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="label">Caixa:</span>
                            <span class="value"><?php echo htmlspecialchars($row['caixa']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-results">Nenhum resultado encontrado.</p>
    <?php endif; ?>
</body>
</html>
