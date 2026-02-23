<?php
session_start();
require 'conexao.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['erro' => 'Não logado']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$acao = $_GET['acao'] ?? '';

if ($acao === 'toggle') {
    $data = json_decode(file_get_contents('php://input'), true);
    $anime_id = (int)$data['id'];
    $title = $conn->real_escape_string($data['title']);
    $image = $conn->real_escape_string($data['image']);

    $verifica = $conn->query("SELECT id FROM favoritos WHERE usuario_id = $usuario_id AND anime_id = $anime_id");
    
    if ($verifica->num_rows > 0) {
        $conn->query("DELETE FROM favoritos WHERE usuario_id = $usuario_id AND anime_id = $anime_id");
        echo json_encode(['status' => 'removido']);
    } else {
        $conn->query("INSERT INTO favoritos (usuario_id, anime_id, anime_title, anime_image, user_rating) VALUES ($usuario_id, $anime_id, '$title', '$image', 0)");
        echo json_encode(['status' => 'adicionado']);
    }

} elseif ($acao === 'listar_ids') {
    // Agora busca o ID do anime e a nota que o utilizador deu
    $result = $conn->query("SELECT anime_id, user_rating FROM favoritos WHERE usuario_id = $usuario_id");
    $dados = [];
    while ($row = $result->fetch_assoc()) {
        $dados[] = [
            'id' => (int)$row['anime_id'],
            'rating' => (int)$row['user_rating']
        ];
    }
    echo json_encode($dados);

} elseif ($acao === 'rate') {
    // Nova ação para guardar a nota
    $data = json_decode(file_get_contents('php://input'), true);
    $anime_id = (int)$data['id'];
    $rating = (int)$data['rating'];

    $conn->query("UPDATE favoritos SET user_rating = $rating WHERE usuario_id = $usuario_id AND anime_id = $anime_id");
    echo json_encode(['status' => 'sucesso', 'rating' => $rating]);

} elseif ($acao === 'meus_favoritos') {
    $result = $conn->query("SELECT anime_id as mal_id, anime_title as title, anime_image as image_url, user_rating FROM favoritos WHERE usuario_id = $usuario_id");
    $animes = [];
    while ($row = $result->fetch_assoc()) {
        $animes[] = [
            'mal_id' => $row['mal_id'],
            'title' => $row['title'],
            'images' => ['jpg' => ['large_image_url' => $row['image_url']]],
            'user_rating' => $row['user_rating']
        ];
    }
    echo json_encode($animes);
}
?>