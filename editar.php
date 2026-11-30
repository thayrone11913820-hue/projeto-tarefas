
<?php
require_once __DIR__ . '/config/database.php';

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("Mensagem não encontrada.");
}

$status = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $mensagem = trim($_POST["mensagem"]);

    try {
        $sql = "UPDATE tarefas
                SET nome = :nome, mensagem = :mensagem
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nome" => $nome,
            ":mensagem" => $mensagem,
            ":id" => $id
        ]);

        header("Location: listar.php");
        exit;

    } catch (PDOException $e) {
        $status = "Erro ao atualizar mensagem.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = :id");
$stmt->execute([":id" => $id]);

$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    die("Mensagem não encontrada.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar mensagem | Connect+</title>
</head>
<body>

<h1>Editar mensagem</h1>

<?php if ($status !== ""): ?>
    <p><?= htmlspecialchars($status) ?></p>
<?php endif; ?>

<form method="POST">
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

<a href="listar.php">Voltar para mensagens</a>

</body>
</html>
