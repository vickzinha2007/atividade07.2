<?php
require "db.php";

$id    = (int)($_POST["id"] ?? 0); // se vier >0, é edição
$nome  = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");

// função para exibir erro com estilo
function mostrarErro($mensagem) {
    ?>
    <!doctype html>
    <html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>Erro</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="formulario">
            <h2>Salvar</h2>
            <p><?= htmlspecialchars($mensagem) ?></p>
            <a href="listar.php" class="btn">Voltar</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// validações simples
if ($nome === "" || $email === "") {
    mostrarErro("Preencha nome e e-mail.");
}

if ($id > 0) {
    // UPDATE
    $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        mostrarErro("Erro ao preparar: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssi", $nome, $email, $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        header("Location: listar.php?msg=atualizado");
        exit;
    } else {
        mostrarErro("Erro ao atualizar: " . mysqli_stmt_error($stmt));
    }

} else {
    // INSERT
    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        mostrarErro("Erro ao preparar: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ss", $nome, $email);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        header("Location: listar.php?msg=inserido");
        exit;
    } else {
        mostrarErro("Erro ao inserir: " . mysqli_stmt_error($stmt));
    }
}
?>
