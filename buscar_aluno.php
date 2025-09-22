<?php
require_once './db_connection.php';

if (isset($_POST['search'])) {
    $search = trim($_POST['search']);
    
    try {
        $query = "SELECT * FROM alunos WHERE 1=1";
        $params = [];

        // Check if search term is a date
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $search)) {
            $data_formatada = DateTime::createFromFormat('d/m/Y', $search);
            if ($data_formatada) {
                $query .= " AND data_nascimento = :data_nascimento";
                $params[':data_nascimento'] = $data_formatada->format('Y-m-d');
            }
        } else {
            // Search by name
            $query .= " AND nome LIKE :nome";
            $params[':nome'] = "%$search%";
        }

        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($aluno) {
            echo json_encode([
                'success' => true,
                'aluno' => $aluno
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Aluno não encontrado'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao buscar aluno: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Termo de busca não fornecido'
    ]);
}
?>