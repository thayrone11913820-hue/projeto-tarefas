
<?php
require_once __DIR__ . '/config/database.php';

$sql = "SELECT id, nome, mensagem FROM tarefas ORDER BY id DESC";
$stmt = $pdo->query($sql);
$mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect+ | Mensagens cadastradas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #050914, #101d35);
            color: white;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .mensagem {
            background: #111e33;
            border: 1px solid #263d5c;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
        }

        h1 {
            color: #3295ff;
        }

        a {
            color: #3295ff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Connect+</h1>
        <h2>Mensagens cadastradas</h2>

        <?php if (count($mensagens) > 0): ?>

            <?php foreach ($mensagens as $mensagem): ?>
                <div class="mensagem">
                    <h3>
                        <?= htmlspecialchars($mensagem['nome']) ?>
                    </h3>

                    <p>
                        <?= nl2br(htmlspecialchars($mensagem['mensagem'])) ?>
                    </p><a href="editar.php?id=<?= $mensagem['id'] ?>"
   style="display:inline-block; background:#1877e8; color:white;
   padding:10px 18px; border-radius:6px; margin-top:10px;">
   Editar
</a>
                
<form action="excluir.php" method="POST"
      onsubmit="return confirm('Tem certeza que deseja excluir esta mensagem?');">

    <input type="hidden" name="id"
           value="<?= (int) $mensagem['id'] ?>">

    <button type="submit"
            style="background:#dc3545; color:white; padding:10px 18px; border-radius:6px; margin-top:10px;">
        Excluir
    </button>

</form>

</div>
            <?php endforeach; ?>

        <?php else: ?>
            <p>Nenhuma mensagem cadastrada.</p>
        <?php endif; ?>

        <a href="contato.php">Voltar para o formulário</a>
    </div>
</body>
</html>
