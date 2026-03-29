<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>CRUD - php</title>
</head>
<body>

<div class="flex items-center justify-center h-screen gap-5 flex-col">
    <h1>Cadastrar usuários</h1>
    <h4>Lista de usuários
        <a href="criar.php" class="rounded-md bg-blue-600 text-white p-2 hover:bg-blue-700">Adicionar usuários</a>
    </h4>

    <table class="border-collapse md:border-separate border border-gray-400">
    <thead>
    <tr class="bg-gray-200">
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Nascimento</th>
        <th>Ações</th>
    </tr>
    </thead>

    <tbody>

<?php
include 'conexao.php';

$usuarios = $pdo->query("SELECT id, nome, email, nascimento FROM usuarios");
foreach ($usuarios as $usuario):
?>
<tr>
    <td><?= $usuario['id'] ?></td>
    <td><?= $usuario['nome'] ?></td>
    <td><?= $usuario['email'] ?></td>
    <td><?= $usuario['nascimento'] ?></td>
    <td>
        <a href="editar.php?id=<?= $usuario['id'] ?>" class="rounded-md bg-emerald-600 text-white p-2 hover:bg-emerald-700">Editar</a>
        <a href="excluir.php?id=<?= $usuario['id'] ?>" class="rounded-md bg-red-600 text-white p-2 hover:bg-red-700" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
    </tbody>
    </table>

</div>

</body>
</html>