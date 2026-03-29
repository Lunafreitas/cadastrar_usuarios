<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar usuário</h1>
    <form action="" method="post">
    <label>Nome</label>
    <input type="text" name="name">
    <br>
    <label>Email</label>
    <input type="email" name="email">
    <br>
    <label>Senha</label>
    <input type="password" name="password">
    <br>
    <label>Data de nascimento</label>
    <input type="date" name="nascimento">
    <br>
    <button type="submit" name="submit">Salvar Alterações</button>
    <a href="index.php">Voltar</a>
    </form>

<?php
include 'conexao.php';
$id = $_GET['id'] ?? null;

if (isset($_POST['submit'])) {
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $nascimento = $_POST['nascimento'];

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, email=?, senha=?, nascimento=? WHERE id=?");
    $stmt->execute([$nome, $email, $senha_hash, $nascimento, $id]);
    header("Location: index.php");
    exit;
}
?>
    
</body>
</html>