<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Usuário</title>
</head>
<body>

    <h1>Adicionar usuário</h1>
    <form action="" method="post">
        <label>Nome</label>
        <input type="text" name="name" required>
        <br>
        <label>Email</label>
        <input type="email" name="email" required>
        <br>
        <label>Senha</label>
        <input type="password" name="password" required>
        <br>
        <label>Data de nascimento</label>
        <input type="date" name="nascimento" required>
        <br>
        <button type="submit" name="submit">Salvar</button>
        <a href="index.php">Voltar</a>
    </form>

<?php
include 'conexao.php';

if (isset($_POST['submit'])) {
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $nascimento = $_POST['nascimento'];

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, nascimento) VALUES (:nome, :email, :senha,:nascimento)");

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':senha', $senha_hash);
    $stmt->bindValue(':nascimento', $nascimento);
    $stmt->execute();

    if ($stmt->rowCount()) {
        header("Location: index.php");
        exit;
    } else {
        exit("Erro ao cadastrar usuário.");
    }
}
?>
</body>
</html>