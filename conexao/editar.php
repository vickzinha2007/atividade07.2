<?php
// editar.php
require 'db.php';

// valida e obtém o id da query string
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    header('Location: listar.php');
    exit;
}

$sql = "SELECT id, nome, email FROM usuarios WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Erro na consulta: ' . $conn->error);
}

$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$usuario = $res->fetch_assoc();

$stmt->close();
$conn->close();

if (!$usuario) {
    die('Usuário não encontrado. <a href="listar.php">Voltar</a>');
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar usuário</title>
    <!-- Importa o CSS global -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Editar usuário #<?= (int)$usuario['id'] ?></h2>

    <form class="formulario" method="post" action="salvar.php">
        <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">

        <label for="nome">Nome:</label><br>
        <input id="nome" name="nome" 
               value="<?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>" 
               required><br><br>

        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" 
               value="<?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>" 
               required><br><br>

        <button type="submit">Salvar</button>
        <a href="listar.php" class="btn-cancelar">Cancelar</a>
    </form>
</body>
</html>
