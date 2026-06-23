<?php
<<<<<<< HEAD
session_start();
=======
require_once './auth.php';
require_login();
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)

// Verificar se há mensagem de confirmação
$showModal = false;
$modalContent = '';
$modalType = '';

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
    $showModal = true;
    
    if ($msg === 'success' && isset($_GET['passivo'])) {
        $passivo = $_GET['passivo'];
        $modalContent = 'Aluno cadastrado com sucesso!<br><strong>Passivo: ' . number_format($passivo, 0, '', '.') . '</strong>';
        $modalType = 'success';
    } elseif ($msg === 'updated') {
        $modalContent = 'Dados atualizados com sucesso!';
        $modalType = 'success';
    } elseif ($msg === 'error' && isset($_GET['details'])) {
        $details = $_GET['details'];
        $modalContent = 'Erro: ' . htmlspecialchars($details);
        $modalType = 'error';
    }
}

if (isset($_GET['id'])) {
    require_once './db_connection.php';
    $id = $_GET['id'];

    $query = "SELECT * FROM alunos WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($result) {
        $registro = $result[0];
        
        if ($registro['data_nascimento']) {
            $registro['data_nascimento'] = date('Y-m-d', strtotime($registro['data_nascimento']));
        }

        $nome = $registro['nome'];
        $dataNascimento = $registro['data_nascimento'];
        $numeroPassivo = $registro['numero_passivo'];
        $caixa = $registro['caixa'];
        $matricula = $registro['matricula'];
        $disabled = 'disabled';
    } else {
        $mensagem = "Registro não encontrado.";
    }
} else {
    // Para novos cadastros, gerar próximo número do passivo
    require_once './db_connection.php';
    $queryMax = "
        SELECT GREATEST(
            COALESCE(MAX(CAST(numero_passivo AS UNSIGNED)), 28911),
            COALESCE((SELECT valor_atual FROM app_sequences WHERE nome = 'numero_passivo'), 28911)
        ) AS max_passivo
        FROM alunos
        WHERE numero_passivo REGEXP '^[0-9]+$'
    ";
    $stmtMax = $conn->prepare($queryMax);
    $stmtMax->execute();
    $result = $stmtMax->fetch(PDO::FETCH_ASSOC);
    $numeroPassivo = max(28912, (int)($result['max_passivo'] ?? 28911) + 1);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CEF 411 - Cadastro de Dados</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --accent: #0ea5e9;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --background: #0f172a;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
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
            background: var(--background);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            padding: 2rem 1rem;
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

        .back-btn {
            position: fixed;
            top: 2rem;
            left: 2rem;
            z-index: 100;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            padding: 0.75rem 1.25rem;
            border-radius: 14px;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-lg);
            cursor: pointer;
            font-family: inherit;
        }

        .back-btn:hover {
            transform: translateX(-4px);
            background: white;
        }

        .form-container {
            position: relative;
            z-index: 2;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 32px;
            box-shadow: var(--shadow-lg);
            width: 100%;
            max-width: 480px;
            border: 1px solid var(--glass-border);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            margin: auto;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.25);
        }

        .form-icon i {
            font-size: 1.75rem;
            color: white;
        }

        h1 {
            color: var(--background);
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 0.9375rem;
            font-weight: 500;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .input-group label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--background);
            margin-left: 0.25rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 1.25rem;
            color: var(--text-muted);
            font-size: 1.1rem;
            transition: all 0.2s ease;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 1rem 1rem 1rem 3.25rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            font-size: 1rem;
            font-family: inherit;
            color: var(--background);
            transition: all 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        input:focus + i {
            color: var(--primary);
        }

        input[readonly] {
            background-color: #f1f5f9;
            cursor: not-allowed;
            color: var(--text-muted);
        }

        .submit-btn {
            background: var(--primary);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Modal Styles */
        .modal-overlay-form {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease-out;
        }
        
        .modal-content-form {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: var(--shadow-lg);
            animation: modalBounceIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .modal-success { border-top: 6px solid var(--success); }
        .modal-error { border-top: 6px solid var(--danger); }
        
        .modal-icon-form {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }
        
        .modal-message-form {
            font-size: 1.125rem;
            margin-bottom: 2rem;
            color: var(--text-main);
            line-height: 1.5;
            font-weight: 500;
        }
        
        .btn-close-form {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 2.5rem;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-close-form:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        @keyframes modalBounceIn {
            0% { opacity: 0; transform: scale(0.8) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        @media (max-width: 768px) {
            .back-btn { top: 1rem; left: 1rem; padding: 0.5rem 1rem; }
            .form-container { padding: 2rem; border-radius: 24px; }
            h1 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <button type="button" class="back-btn" onclick="fecharPagina()">
        <i class="fas fa-arrow-left"></i> Voltar
    </button>
    
    <div class="form-container">
        <div class="form-header">
            <div class="form-icon">
                <i class="fas <?php echo isset($id) ? 'fa-user-edit' : 'fa-user-plus'; ?>"></i>
            </div>
            <h1><?php echo isset($id) ? 'Editar Aluno' : 'Novo Cadastro'; ?></h1>
            <p class="subtitle">CEF 411 de Samambaia</p>
        </div>
        
        <form action="./process.php" method="post">
            <div class="input-group">
                <label for="nome">Nome Completo</label>
                <div class="input-wrapper">
                    <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" required value="<?php echo isset($nome) ? htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="input-group">
                <label for="dataNascimento">Data de Nascimento</label>
                <div class="input-wrapper">
                    <input type="date" id="dataNascimento" name="dataNascimento" required value="<?php echo isset($dataNascimento) ? htmlspecialchars($dataNascimento, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class="fas fa-calendar"></i>
                </div>
            </div>

            <div class="input-group">
                <label for="numeroPassivo">Número Passivo</label>
                <div class="input-wrapper">
                    <input type="text" id="numeroPassivo" name="numeroPassivo" placeholder="Gerado automaticamente" readonly value="<?php echo isset($numeroPassivo) ? htmlspecialchars($numeroPassivo, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>

            <div class="input-group">
                <label for="caixa">Caixa</label>
                <div class="input-wrapper">
                    <input type="number" id="caixa" name="caixa" placeholder="Número da caixa" required value="<?php echo isset($caixa) ? htmlspecialchars($caixa, ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class="fas fa-box"></i>
                </div>
            </div>

            <div class="input-group">
                <label for="matricula">Matrícula / Código</label>
                <div class="input-wrapper">
                    <input type="text" id="matricula" name="matricula" placeholder="Digite a matrícula" required value="<?php echo isset($matricula) ? htmlspecialchars($matricula, ENT_QUOTES, 'UTF-8') : ''; ?>" <?php echo isset($disabled) ? $disabled : ''; ?>>
                    <i class="fas fa-id-card"></i>
                </div>
            </div>

            <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>">

            <button type="submit" class="submit-btn">
                <i class="fas fa-save"></i> <?php echo isset($id) ? 'Atualizar Dados' : 'Salvar Cadastro'; ?>
            </button>
        </form>
    </div>

    <!-- Modal de Confirmação -->
    <?php if ($showModal): ?>
    <div id="confirmationModal" class="modal-overlay-form">
        <div class="modal-content-form <?php echo $modalType === 'success' ? 'modal-success' : 'modal-error'; ?>">
            <div class="modal-icon-form">
                <?php if ($modalType === 'success'): ?>
                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                <?php else: ?>
                    <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                <?php endif; ?>
            </div>
            <div class="modal-message-form">
                <?php echo $modalContent; ?>
            </div>
            <button class="btn-close-form" onclick="closeModalForm()">Fechar</button>
        </div>
    </div>
    <?php endif; ?>

    <script>
        function fecharPagina() {
            if (window.opener) {
                window.close();
            } else {
                window.location.href = 'home.php';
            }
        }

        function closeModalForm() {
            const modal = document.getElementById('confirmationModal');
            if (modal) {
                modal.style.opacity = '0';
                setTimeout(function() {
                    modal.style.display = 'none';
                    const url = new URL(window.location);
                    url.searchParams.delete('msg');
                    url.searchParams.delete('passivo');
                    url.searchParams.delete('details');
                    window.history.replaceState({}, document.title, url.pathname);
                    if (url.searchParams.has('id')) {
                         window.location.href = 'home.php';
                    }
                }, 200);
            }
        }

        document.addEventListener('click', function(e) {
            const modal = document.getElementById('confirmationModal');
            if (modal && e.target === modal) {
                closeModalForm();
            }
        });
    </script>
</body>
</html>
