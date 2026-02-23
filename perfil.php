<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoNome = $conn->real_escape_string($_POST['nome']);
    $novaSenha = $_POST['senha'];
    
    $sqlFoto = "";

    // Upload de Imagem
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($extensao, $permitidos)) {
            // Se a pasta não existir, tenta criar automaticamente
            if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

            $novoNomeFoto = uniqid('avatar_') . '.' . $extensao;
            $destino = 'uploads/' . $novoNomeFoto;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
                $sqlFoto = ", foto_perfil = '$destino'";
                $_SESSION['usuario_foto'] = $destino; 
            } else {
                $erro = "Erro ao guardar a imagem. Verifica as permissões da pasta 'uploads'.";
            }
        } else {
            $erro = "Formato inválido. Usa apenas JPG, PNG ou WEBP.";
        }
    }

    if (empty($erro)) {
        if (!empty($novaSenha)) {
            $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = '$novoNome', senha = '$senhaHash' $sqlFoto WHERE id = $usuario_id";
        } else {
            $sql = "UPDATE usuarios SET nome = '$novoNome' $sqlFoto WHERE id = $usuario_id";
        }

        if ($conn->query($sql) === TRUE) {
            $_SESSION['usuario_nome'] = $novoNome; 
            $mensagem = "Perfil atualizado com sucesso!";
        } else {
            $erro = "Erro ao atualizar base de dados.";
        }
    }
}

// Buscar dados atuais
$sql_user = "SELECT nome, email, foto_perfil FROM usuarios WHERE id = $usuario_id";
$result_user = $conn->query($sql_user);
$user_data = $result_user->fetch_assoc();
$fotoAtual = (!empty($user_data['foto_perfil']) && file_exists($user_data['foto_perfil'])) ? $user_data['foto_perfil'] : 'https://ui-avatars.com/api/?name=' . urlencode($user_data['nome']) . '&background=random';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O Meu Perfil - AnimeDPM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #030712; color: white; }
        .glass-effect { background: rgba(17, 24, 39, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-xl glass-effect rounded-2xl p-8 z-10 relative shadow-2xl">
        <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-800">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-400 to-pink-500 bg-clip-text text-transparent">O Meu Perfil</h1>
            <a href="index.php" class="p-2 rounded-xl bg-gray-800 text-gray-400 hover:text-white hover:bg-gray-700 transition-all flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
            </a>
        </div>

        <?php if ($mensagem): ?>
            <div class="mb-6 p-4 rounded-xl bg-green-500/20 border border-green-500/50 text-green-400 flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5"></i> <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-500/20 border border-red-500/50 text-red-400 flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="perfil.php" enctype="multipart/form-data" class="space-y-6">
            
            <div class="flex flex-col items-center mb-8">
                <div class="relative group cursor-pointer w-32 h-32 rounded-full">
                    <img id="previewFoto" src="<?php echo $fotoAtual; ?>" alt="Foto de Perfil" class="w-32 h-32 rounded-full object-cover border-4 border-purple-500/30 shadow-xl group-hover:opacity-50 transition-all">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <i data-lucide="camera" class="w-8 h-8 text-white"></i>
                    </div>
                    <input type="file" name="foto" id="inputFoto" accept="image/png, image/jpeg, image/webp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" title="Alterar Foto">
                </div>
                <p class="text-sm text-gray-400 mt-3 text-center">Clica na imagem para alterar<br><span class="text-xs">(JPG, PNG ou WEBP)</span></p>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm text-gray-400 ml-1">Nome de Exibição</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"></i>
                        <input type="text" name="nome" value="<?php echo htmlspecialchars($user_data['nome']); ?>" required class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl pl-10 pr-4 py-3 outline-none focus:border-purple-500 transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-gray-400 ml-1">E-mail (Apenas Leitura)</label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-600"></i>
                        <input type="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" disabled class="w-full bg-gray-900/50 border border-gray-800 text-gray-500 rounded-xl pl-10 pr-4 py-3 outline-none cursor-not-allowed">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-gray-400 ml-1">Nova Palavra-passe</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"></i>
                        <input type="password" name="senha" placeholder="Deixa em branco para manter a atual" class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl pl-10 pr-4 py-3 outline-none focus:border-purple-500 transition-all">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white font-medium py-3 px-8 rounded-xl hover:opacity-90 transition-all shadow-lg shadow-purple-500/30">
                    Guardar Alterações
                </button>
            </div>
        </form>
    </div>

    <script>
        lucide.createIcons();
        document.getElementById('inputFoto').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewFoto').src = e.target.result;
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>