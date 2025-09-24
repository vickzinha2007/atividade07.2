<?php
require "db.php";

// Pega o ID da query string de forma segura
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    $erro = "ID inválido.";
} else {
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // Redireciona se excluir com sucesso
            header("Location: listar.php?msg=excluido");
            exit;
        } else {
            $erro = "Erro ao excluir: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $erro = "Erro na consulta: " . $conn->error;
    }
}

$conn->close();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Excluir usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="formulario">
        <h2>Erro ao excluir</h2>
        <p><?= htmlspecialchars($erro ?? "Erro desconhecido") ?></p>
        <a href="listar.php" class="btn">Voltar para lista</a>
    </div>
</body>
</html>
