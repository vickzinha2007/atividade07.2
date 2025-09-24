<?php
require "db.php";

// Buscar usuários
$result = mysqli_query($conn, "SELECT id, nome, email FROM usuarios ORDER BY id DESC");

$usuarios = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $usuarios[] = $row;
    }
    mysqli_free_result($result);
}

mysqli_close($conn);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de usuários</title>
    <!-- Importando o CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Usuários cadastrados</h2>
    <p><a href="form.html" class="btn btn-add">Cadastrar novo</a></p>

    <?php if (empty($usuarios)): ?>
        <p>Ninguém cadastrado ainda.</p>
    <?php else: ?>
        <table class="tabela">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['nome']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <a href="editar.php?id=<?= (int)$u['id'] ?>" class="btn btn-edit">Editar</a>
                    <a href="excluir.php?id=<?= (int)$u['id'] ?>" 
                       class="btn btn-delete"
                       onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                       Excluir
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
