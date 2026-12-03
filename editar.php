
<?php
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id) {
    header('Location: listar.php');
    exit;
}

// Buscar a tarefa
$stmt = $pdo->prepare(
    'SELECT id, nome, mensagem FROM tarefas WHERE id = :id'
);
$stmt->execute([':id' => $id]);

$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header('Location: listar.php');
    exit;
}

$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '' || $mensagem === '') {
        $status = 'Preencha todos os campos.';
        $tarefa['nome'] = $nome;
        $tarefa['mensagem'] = $mensagem;
    } else {
        $sql = 'UPDATE tarefas
                SET nome = :nome, mensagem = :mensagem
                WHERE id = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':mensagem' => $mensagem,
            ':id' => $id
        ]);

        header('Location: listar.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar tarefa</title>
</head>
<body>

    <h1>Editar tarefa</h1>

    <?php if ($status !== ''): ?>
        <p><?= htmlspecialchars($status) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)$id) ?>">

        <label>Nome:</label>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($tarefa['nome']) ?>"
               required>

        <br><br>

        <label>Mensagem:</label>
        <textarea name="mensagem" required><?= htmlspecialchars($tarefa['mensagem']) ?></textarea>

        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <br>

    <a href="listar.php">Voltar</a>

</body>
</html>
