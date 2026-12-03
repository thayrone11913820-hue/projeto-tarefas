
<?php
require_once __DIR__ . '/config/database.php';

// Verificar se a requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar.php');
    exit;
}

// Receber e validar o ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: listar.php');
    exit;
}

// Excluir a tarefa
$sql = "DELETE FROM tarefas WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $id
]);

// Voltar para a listagem
header('Location: listar.php');
exit;
