<?php
require_once './auth.php';
require_login();
require_once './db_connection.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'];
        $dataNascimento = $_POST['dataNascimento'];
        $caixa = $_POST['caixa'];
        $matricula = $_POST['matricula'];
        $id = $_POST['id'];

        if ($id) {
            // Atualização - não modifica o número do passivo
            $stmt = $conn->prepare("UPDATE alunos SET nome = :nome, data_nascimento = :dataNascimento, caixa = :caixa, matricula = :matricula WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':matricula', $matricula);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':dataNascimento', $dataNascimento);
            $stmt->bindParam(':caixa', $caixa);
            $stmt->execute();
            
            // Redirecionar com mensagem de sucesso para atualização
            header("Location: ./form.php?msg=updated");
            exit();
        } else {
            // Novo cadastro - gerar número do passivo automaticamente
            // Usar transação para garantir numeração consecutiva
            $conn->beginTransaction();
            
            try {
                // Mantém a sequência consistente mesmo com múltiplas execuções concorrentes.
                $stmtSeedSequence = $conn->prepare("
                    INSERT INTO app_sequences (nome, valor_atual)
                    SELECT 'numero_passivo', COALESCE(MAX(CAST(numero_passivo AS UNSIGNED)), 28911)
                    FROM alunos
                    ON DUPLICATE KEY UPDATE valor_atual = GREATEST(valor_atual, VALUES(valor_atual))
                ");
                $stmtSeedSequence->execute();

                $stmtNextSequence = $conn->prepare("
                    UPDATE app_sequences
                    SET valor_atual = LAST_INSERT_ID(valor_atual + 1)
                    WHERE nome = 'numero_passivo'
                ");
                $stmtNextSequence->execute();

                $proximoPassivoNumero = (int) $conn->lastInsertId();
                
                // Inserir novo registro com número do passivo como inteiro
                $stmt = $conn->prepare("INSERT INTO alunos (nome, data_nascimento, numero_passivo, caixa, matricula) VALUES (:nome, :dataNascimento, :numeroPassivo, :caixa, :matricula)");
                $stmt->bindParam(':numeroPassivo', $proximoPassivoNumero);
                $stmt->bindParam(':matricula', $matricula);
                $stmt->bindParam(':nome', $nome);
                $stmt->bindParam(':dataNascimento', $dataNascimento);
                $stmt->bindParam(':caixa', $caixa);
                $stmt->execute();
                
                $conn->commit();
                
                header("Location: ./form.php?msg=success&passivo=" . $proximoPassivoNumero);
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
        }
    }
} catch (PDOException $e) {
    // Redirecionar com mensagem de erro
    header("Location: ./home.php?msg=error&details=" . urlencode($e->getMessage()));
    exit();
}
