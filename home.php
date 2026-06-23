<?php
require_once './auth.php';
require_once './db_connection.php';

$loggedUser = require_login();

if (isset($_GET['clear'])) {
    clear_app_cookie('passivo_last_search');
    header('Location: home.php');
    exit();
}

if (isset($_POST['submit']) || isset($_POST['search_action'])) {
    $nome = trim((string) ($_POST['nome'] ?? ''));
    $data_nascimento = trim((string) ($_POST['data_nascimento'] ?? ''));

    if ($nome === '' && $data_nascimento === '') {
        header('Location: home.php?clear=1');
        exit();
    }

    $queryParams = ['searched' => '1'];

    if ($nome !== '') {
        $queryParams['nome'] = $nome;
        set_app_cookie('passivo_last_search', $nome, time() + 2592000);
    }

    if ($data_nascimento !== '') {
        $queryParams['data_nascimento'] = $data_nascimento;
    }

    header('Location: home.php?' . http_build_query($queryParams));
    exit();
}

<<<<<<< HEAD
if (isset($_GET['clear'])) {
    $_SESSION['search_results'] = [];
    $_SESSION['search_submitted'] = false;
    $_SESSION['search_form_data'] = ['nome' => '', 'data_nascimento' => ''];
    header("Location: home.php");
    exit();
}

$result = $_SESSION['search_results'] ?? [];
$is_search_submit = isset($_SESSION['search_submitted']) ? $_SESSION['search_submitted'] : false;

if (isset($_POST['submit']) || isset($_POST['search_action'])) {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $data_nascimento = isset($_POST['data_nascimento']) ? trim($_POST['data_nascimento']) : '';
=======
$form_data = [
    'nome' => trim((string) ($_GET['nome'] ?? '')),
    'data_nascimento' => trim((string) ($_GET['data_nascimento'] ?? '')),
];
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)

$is_search_submit = isset($_GET['searched']) && $_GET['searched'] === '1';
$result = [];

if ($is_search_submit) {
    $query = 'SELECT * FROM alunos WHERE 1=1';
    $params = [];
    $conditions = [];
<<<<<<< HEAD
    
    if (!empty($nome)) {
        $conditions[] = "UPPER(nome) LIKE UPPER(:nome)";
        $params[':nome'] = "%$nome%";
    }
    
    if (!empty($data_nascimento)) {
        // Tentar converter dd/mm/aaaa para yyyy-mm-dd
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $data_nascimento, $matches)) {
            $dia = $matches[1];
            $mes = $matches[2];
            $ano = $matches[3];
            
            if (checkdate($mes, $dia, $ano)) {
                $data_formatada = "$ano-$mes-$dia";
                $conditions[] = "data_nascimento = :data_nascimento";
                $params[':data_nascimento'] = $data_formatada;
            }
        } else {
            // Se não estiver no formato dd/mm/aaaa, tentar busca direta (caso o banco use outro formato ou texto)
            $conditions[] = "data_nascimento LIKE :data_nasc_raw";
            $params[':data_nasc_raw'] = "%$data_nascimento%";
        }
    }
    
    if (!empty($conditions)) {
        $query .= " AND (" . implode(" OR ", $conditions) . ")";
    } else {
        // Se o botão foi clicado mas os campos estão vazios, recarregar para limpar
        session_write_close();
        header("Location: home.php?clear=1");
        exit();
    }

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Armazenar na sessão para evitar erro de reenvio
    $_SESSION['search_results'] = $result;
    $_SESSION['search_submitted'] = true;
    $_SESSION['search_form_data'] = [
        'nome' => $nome,
        'data_nascimento' => $data_nascimento
    ];
    
    // Armazenar o último nome pesquisado (se não estiver vazio)
    if (!empty($nome)) {
        $_SESSION['ultimo_pesquisado'] = $nome;
    }

    session_write_close();
    header("Location: home.php");
    exit();
}

// Obter dados do formulário da sessão para manter preenchido
$form_data = $_SESSION['search_form_data'] ?? ['nome' => '', 'data_nascimento' => ''];
=======

    if ($form_data['nome'] !== '') {
        $conditions[] = 'UPPER(nome) LIKE UPPER(:nome)';
        $params[':nome'] = '%' . $form_data['nome'] . '%';
    }

    if ($form_data['data_nascimento'] !== '') {
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $form_data['data_nascimento'], $matches)) {
            $dia = $matches[1];
            $mes = $matches[2];
            $ano = $matches[3];

            if (checkdate((int) $mes, (int) $dia, (int) $ano)) {
                $conditions[] = 'data_nascimento = :data_nascimento';
                $params[':data_nascimento'] = $ano . '-' . $mes . '-' . $dia;
            }
        } else {
            $conditions[] = 'data_nascimento LIKE :data_nasc_raw';
            $params[':data_nasc_raw'] = '%' . $form_data['data_nascimento'] . '%';
        }
    }

    if (!empty($conditions)) {
        $query .= ' AND (' . implode(' OR ', $conditions) . ')';
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetchAll();
    }
}

$ultimoPesquisado = $_COOKIE['passivo_last_search'] ?? 'Nenhuma';
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)

// Verificar se há mensagens para exibir
if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
    $showModal = true;
    $modalContent = '';
    $modalType = '';
    
    if ($msg === 'success') {
        $passivo = isset($_GET['passivo']) ? $_GET['passivo'] : '';
        $modalContent = 'Aluno cadastrado!<br><strong>Passivo: ' . number_format($passivo, 0, '', '.') . '</strong>';
        $modalType = 'success';
    } elseif ($msg === 'updated') {
        $modalContent = 'Dados atualizados!';
        $modalType = 'success';
    } elseif ($msg === 'error') {
        $details = isset($_GET['details']) ? $_GET['details'] : 'Erro desconhecido';
        $modalContent = 'Erro: ' . htmlspecialchars($details);
        $modalType = 'error';
    }
}
?>

<!-- Modal de Confirmação Compacto -->
<?php if (isset($showModal) && $showModal): ?>
<div id="confirmationModal" class="modal-overlay">
    <div class="modal-content-compact modal-<?php echo $modalType; ?>">
        <div class="modal-icon">
            <?php echo $modalType === 'success' ? '✅' : '❌'; ?>
        </div>
        <div class="modal-message">
            <?php echo $modalContent; ?>
        </div>
        <button class="btn-close-compact" onclick="closeModalAndOpenForm()">Fechar</button>
    </div>
</div>

<script>
// Função para fechar o modal e abrir novo cadastro
function closeModalAndOpenForm() {
    const modal = document.getElementById('confirmationModal');
    if (modal) {
        modal.style.opacity = '0';
        setTimeout(function() {
            modal.style.display = 'none';
            // Limpar a URL
            const url = new URL(window.location);
            url.searchParams.delete('msg');
            url.searchParams.delete('passivo');
            url.searchParams.delete('details');
            window.history.replaceState({}, document.title, url.pathname);
            
            // Redirecionar para novo cadastro na mesma janela
            window.location.href = 'form.php';
        }, 200);
    }
}

// Auto-fechar após 3 segundos e abrir novo cadastro
setTimeout(function() {
    closeModalAndOpenForm();
}, 3000);

// Fechar modal ao clicar fora dele
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('confirmationModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModalAndOpenForm();
            }
        });
    }
});
</script>
<?php endif; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Consulta Passivo CEF 411</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --accent: #0ea5e9;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --background: #f8fafc;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.2);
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
            overflow-x: hidden;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(14, 165, 233, 0.15) 0px, transparent 50%);
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .shape {
            position: absolute;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(14, 165, 233, 0.1));
            border-radius: 38% 62% 63% 37% / 41% 44% 56% 59%;
            animation: morph 15s ease-in-out infinite alternate;
        }

        @keyframes morph {
            0% { border-radius: 38% 62% 63% 37% / 41% 44% 56% 59%; transform: translate(0, 0) rotate(0deg); }
            100% { border-radius: 63% 37% 37% 63% / 56% 59% 41% 44%; transform: translate(100px, 50px) rotate(180deg); }
        }

        .shape:nth-child(1) { width: 400px; height: 400px; top: -100px; left: -100px; }
        .shape:nth-child(2) { width: 300px; height: 300px; bottom: -50px; right: -50px; animation-delay: -5s; }
        .shape:nth-child(3) { width: 200px; height: 200px; top: 40%; right: 20%; animation-delay: -10s; }

        /* Navbar */
        .navbar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .nav-brand img {
            height: 40px;
            width: auto;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
        }

        /* Container & Layout */
        .container {
            position: relative;
            z-index: 2;
            max-width: 1440px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* Sidebar & Navigation */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
        }

        .sidebar-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            padding-left: 0.5rem;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            font-family: inherit;
            font-size: 0.9375rem;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
            color: var(--primary);
        }

        .nav-item:hover {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            transform: translateX(4px);
        }

        .nav-item.active {
            background: var(--primary);
            color: white;
        }

        .nav-item.active i {
            color: white;
        }

        /* Search Section */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .search-hero {
            background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
            border-radius: 32px;
            padding: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .search-hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: translate(100px, -100px);
            pointer-events: none;
            z-index: 0;
        }

        .search-hero .search-form-modern {
            position: relative;
            z-index: 1;
        }

        .search-hero h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .search-hero p {
            opacity: 0.9;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .search-form-modern {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 1rem;
            background: white;
            padding: 0.75rem;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
        }

        .input-group-modern {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0 1rem;
            border-right: 1px solid var(--border);
        }

        .input-group-modern:last-child {
            border-right: none;
        }

        .input-group-modern i {
            color: var(--text-muted);
        }

        .input-group-modern input {
            border: none;
            padding: 0.75rem 0;
            width: 100%;
            font-size: 1rem;
            font-family: inherit;
            color: var(--text-main);
        }

        .input-group-modern input:focus {
            outline: none;
        }

        .btn-search {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-search:hover {
            background: var(--primary-hover);
            transform: scale(1.02);
        }

        .btn-clear-modern {
            background: #f1f5f9;
            color: var(--text-main);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: inherit;
        }

        .btn-clear-modern:hover {
            background: #e2e8f0;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            padding: 1.5rem;
            border-radius: 24px;
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: white;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .icon-blue { background: rgba(79, 70, 229, 0.1); color: #4f46e5; }
        .icon-sky { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
        .icon-emerald { background: rgba(16, 185, 129, 0.1); color: #10b981; }

        .stat-info h4 {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }

        .stat-info p {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
        }

        /* Modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            display: none;
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Modal de resultados: só recebe cliques quando aberto (evita bloquear a página após fechar) */
        #resultsModal.modal-overlay:not(.is-open) {
            pointer-events: none;
            visibility: hidden;
        }

        #resultsModal.modal-overlay.is-open {
            display: flex !important;
            pointer-events: auto;
            visibility: visible;
        }

        .modal-container {
            background: white;
            width: 100%;
            max-width: 1000px;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalScale 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes modalScale {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-modern {
            padding: 2rem;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header-modern h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-close-btn {
            background: white;
            border: 1px solid var(--border);
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-close-btn:hover {
            background: #fee2e2;
            color: var(--danger);
            border-color: #fecaca;
        }

        .modal-body-modern {
            padding: 2rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        /* Result Cards */
        .results-grid-modern {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .student-card {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .student-card:hover {
            background: white;
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .student-avatar {
            width: 52px;
            height: 52px;
            color: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .student-name h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.15rem;
            line-height: 1.2;
        }

        .student-id {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .student-id i {
            font-size: 0.7rem;
            opacity: 0.5;
        }

        .student-info-grid {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            padding: 0.5rem 0;
            border-bottom: 1px dashed var(--border);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-row i {
            width: 16px;
            color: var(--primary);
            font-size: 0.9rem;
        }

        .info-row strong {
            color: var(--text-main);
            font-weight: 600;
        }

        .student-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-action {
            flex: 1;
            padding: 0.85rem;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
            filter: brightness(1.1);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .sidebar {
                order: 2;
            }
            .main-content {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .search-form-modern {
                grid-template-columns: 1fr;
            }
            .input-group-modern {
                border-right: none;
                border-bottom: 1px solid var(--border);
                padding: 0.5rem 1rem;
            }
            .search-hero {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <nav class="navbar">
        <a href="home.php" class="nav-brand">
            <img src="images/logomarca.png" alt="Logo">
            <span>CEF 411 de Samambaia</span>
        </a>
        <div class="nav-user">
<<<<<<< HEAD
            <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? 'Administrador'); ?></span>
=======
            <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($loggedUser['nome'] ?? 'Administrador'); ?></span>
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)
            <a href="logout.php" style="color: white; text-decoration: none;" title="Sair">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-grid">
            <!-- Sidebar Navigation -->
            <aside class="sidebar">
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Ações e Documentos</h3>
                    <nav class="nav-menu">
                        <button class="nav-item" onclick="novoCadastro()">
                            <i class="fas fa-user-plus"></i> Novo Cadastro
                        </button>
                        <button class="nav-item" onclick="emitirDeclaracaoComparecimento()">
                            <i class="fas fa-file-signature"></i> Declaração de Comparecimento
                        </button>
                        <button class="nav-item" onclick="emitirDeclaracaoCodhab()">
                            <i class="fas fa-home"></i> Declaração Codhab
                        </button>
                        <button class="nav-item" onclick="emitirDeclaracaoEscolaridade()">
                            <i class="fas fa-graduation-cap"></i> Declaração de Escolaridade
                        </button>
                        <button class="nav-item" onclick="emitirDeclaracaoProvisoria()">
                            <i class="fas fa-file-invoice"></i> Declaração Provisória
                        </button>
                        <button class="nav-item" onclick="emitirResidencia()">
                            <i class="fas fa-map-marker-alt"></i> Declaração de Residência
                        </button>
                    </nav>
                </div>

                <div class="sidebar-card">
                    <h3 class="sidebar-title">Sistema</h3>
                    <nav class="nav-menu">
                        <a href="config.php" class="nav-item">
                            <i class="fas fa-cog"></i> Configurações
                        </a>
                        <a href="logout.php" class="nav-item" style="color: var(--danger);">
                            <i class="fas fa-power-off" style="color: var(--danger);"></i> Sair do Sistema
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <!-- Search Hero -->
                <section class="search-hero">
                    <h2>Consulta de Alunos</h2>
                    <p>Pesquise no banco de dados do passivo escolar da CEF 411.</p>
                    
                    <form method="POST" action="home.php" class="search-form-modern">
                        <input type="hidden" name="search_action" value="1">
                        <div class="input-group-modern">
                            <i class="fas fa-user"></i>
                            <input type="text" 
                                   id="nome"
                                   name="nome" 
                                   placeholder="Nome do aluno"
                                   autocomplete="off"
                                   value="<?php echo htmlspecialchars($form_data['nome'] ?? ''); ?>">
                        </div>
                        
                        <div class="input-group-modern">
                            <i class="fas fa-calendar-alt"></i>
                            <input type="text" 
                                   id="data_nascimento"
                                   name="data_nascimento" 
                                   placeholder="dd/mm/aaaa"
                                   autocomplete="off"
                                   maxlength="10"
                                   value="<?php echo htmlspecialchars($form_data['data_nascimento'] ?? ''); ?>">
                        </div>
                        
                        <div style="display: flex; gap: 0.5rem;">
                            <button type="submit" name="submit" class="btn-search">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <button type="button" class="btn-clear-modern" id="btnLimparBusca" title="Limpar busca">
                                <i class="fas fa-eraser"></i> Limpar
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Stats Overview -->
                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon icon-blue">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Total de Alunos</h4>
                            <p><?php 
                                $stmt_count = $conn->query("SELECT COUNT(*) FROM alunos");
                                echo number_format($stmt_count->fetchColumn(), 0, '', '.');
                            ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon icon-sky">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Última Pesquisa</h4>
                            <p style="font-size: 0.9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 180px;">
<<<<<<< HEAD
                                <?php echo htmlspecialchars($_SESSION['ultimo_pesquisado'] ?? 'Nenhuma'); ?>
=======
                                <?php echo htmlspecialchars($ultimoPesquisado); ?>
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)
                            </p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon icon-emerald">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Status Sistema</h4>
                            <p>Online</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Modal para resultados da busca -->
    <div id="resultsModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header-modern">
                <h2><i class="fas fa-search"></i> Resultados da Busca</h2>
                <button type="button" class="modal-close-btn" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-modern">
                <?php if (!empty($result)): ?>
                    <div class="results-grid-modern">
                        <?php 
                        $colors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'];
                        foreach ($result as $index => $row): 
                            $avatarColor = $colors[$index % count($colors)];
                        ?>
                            <div class="student-card">
                                <div class="student-header">
                                    <div class="student-avatar" style="background: <?php echo $avatarColor; ?>; box-shadow: 0 4px 12px <?php echo $avatarColor; ?>40;">
                                        <?php echo strtoupper(substr($row['nome'], 0, 1)); ?>
                                    </div>
                                    <div class="student-name">
                                        <h3><?php echo htmlspecialchars($row['nome']); ?></h3>
                                        <span class="student-id"><i class="fas fa-fingerprint"></i> ID: #<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></span>
                                    </div>
                                </div>
                                
                                <div class="student-info-grid">
                                    <div class="info-row">
                                        <span><i class="fas fa-calendar-day"></i> Nascimento</span>
                                        <strong>
                                            <?php 
                                            $data_nascimento = new DateTime($row['data_nascimento']);
                                            echo $data_nascimento->format('d/m/Y'); 
                                            ?>
                                        </strong>
                                    </div>
                                    <div class="info-row">
                                        <span><i class="fas fa-file-invoice"></i> Nº Passivo</span>
                                        <strong><?php echo number_format($row['numero_passivo'], 0, '', '.'); ?></strong>
                                    </div>
                                    <div class="info-row">
                                        <span><i class="fas fa-archive"></i> Localização (Caixa)</span>
                                        <strong style="color: var(--accent);"><?php echo htmlspecialchars($row['caixa']); ?></strong>
                                    </div>
                                </div>

                                <div class="student-actions">
                                    <a href="./form.php?id=<?php echo $row['id']?>" class="btn-action" style="background: var(--primary); color: white; border: none;">
                                        <i class="fas fa-user-edit"></i> Acessar Ficha Completa
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($is_search_submit): ?>
                    <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.2;"></i>
                        <p>Nenhum aluno encontrado com esses dados.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function limparBusca() {
            var url = new URL('home.php', window.location.href);
            url.searchParams.set('clear', '1');
            window.location.assign(url.href);
        }

        function novoCadastro() {
            window.location.href = 'form.php';
        }

        function emitirDeclaracaoComparecimento() {
            window.open('comparecimento.html', '_blank');
        }

        function emitirDeclaracaoCodhab() {
            window.open('codhab.html', '_blank');
        }
        
        function emitirDeclaracaoEscolaridade() {
            window.open('escolaridade.html', '_blank');
        }
        
        function emitirDeclaracaoProvisoria() {
            window.open('deprov.html', '_blank');
        }
        function emitirResidencia() {
            window.open('residencia.html', '_blank');
        }
        function emitirHeSgeEf() {
            window.open('hesge.html', '_blank');
        }

        function closeModal() {
            var modal = document.getElementById('resultsModal');
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.style.removeProperty('display');
        }

        // Fechar modal clicando fora dele
        window.addEventListener('click', function(event) {
            var modal = document.getElementById('resultsModal');
            if (modal && event.target === modal) {
                closeModal();
            }
        });

        // Mostrar modal se houver resultados
        <?php if (!empty($result) || ($is_search_submit && empty($result))): ?>
            (function () {
                var modal = document.getElementById('resultsModal');
                if (modal) modal.classList.add('is-open');
            })();
        <?php endif; ?>

        var btnLimpar = document.getElementById('btnLimparBusca');
        if (btnLimpar) {
            btnLimpar.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                limparBusca();
            });
        }

        // Máscara para data de nascimento
        const inputData = document.getElementById('data_nascimento');
        if (inputData) {
            inputData.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) value = value.substring(0, 2) + '/' + value.substring(2);
                if (value.length >= 5) value = value.substring(0, 5) + '/' + value.substring(5, 9);
                e.target.value = value;
            });
        }
    </script>
</body>
</html>
