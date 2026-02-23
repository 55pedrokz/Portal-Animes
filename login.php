<?php
session_start();
require 'conexao.php';

$erro = '';
$sucesso = '';

// Processar Cadastro
if (isset($_POST['cadastrar'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
    if ($conn->query($sql) === TRUE) {
        $sucesso = "Conta criada com sucesso! Faz login.";
    } else {
        $erro = "Erro ao criar conta. E-mail pode já estar em uso.";
    }
}

// Processar Login
if (isset($_POST['logar'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_foto'] = $user['foto_perfil']; // Guarda a foto na sessão
            header("Location: index.php");
            exit;
        } else {
            $erro = "Palavra-passe incorreta.";
        }
    } else {
        $erro = "Utilizador não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AnimeDPM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-gray-950 min-h-screen text-white flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-600 to-pink-600"></div>
        <h2 class="text-3xl font-bold mb-6 text-center text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">AnimeDPM</h2>
        
        <?php if($erro): ?><div class="bg-red-500/20 border border-red-500/50 text-red-400 p-3 rounded-xl mb-4 text-sm"><?php echo $erro; ?></div><?php endif; ?>
        <?php if($sucesso): ?><div class="bg-green-500/20 border border-green-500/50 text-green-400 p-3 rounded-xl mb-4 text-sm"><?php echo $sucesso; ?></div><?php endif; ?>

        <form id="formLogin" method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Digite seu email" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:border-purple-500 outline-none transition-all">
            <input type="password" name="senha" placeholder="Digite sua senha" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:border-purple-500 outline-none transition-all">
            <button type="submit" name="logar" class="w-full py-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 font-bold hover:opacity-90 transition-all shadow-lg shadow-purple-500/30">Entrar</button>
            <p class="text-center text-sm text-gray-400 mt-4 cursor-pointer hover:text-white" onclick="document.getElementById('formLogin').classList.add('hidden'); document.getElementById('formCadastro').classList.remove('hidden');">Ainda não tem conta? Registre agora!!</p>
            <p class="text-center text-sm text-gray-500 mt-2"><a href="index.php" class="hover:text-purple-400">Voltar à página inicial</a></p>
        </form>

        <form id="formCadastro" method="POST" class="space-y-4 hidden">
            <input type="text" name="nome" placeholder="Digite seu nome" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:border-purple-500 outline-none transition-all">
            <input type="email" name="email" placeholder="Digite seu email" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:border-purple-500 outline-none transition-all">
            <input type="password" name="senha" placeholder="Digite sua senha" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:border-purple-500 outline-none transition-all">
            <button type="submit" name="cadastrar" class="w-full py-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 font-bold hover:opacity-90 transition-all shadow-lg shadow-purple-500/30">Registar</button>
            <p class="text-center text-sm text-gray-400 mt-4 cursor-pointer hover:text-white" onclick="document.getElementById('formCadastro').classList.add('hidden'); document.getElementById('formLogin').classList.remove('hidden');">Já tens conta? Entrar</p>
        </form>
    </div>
</body>
</html>