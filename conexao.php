<?php
// Ativar exibição de erros para debug
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root'; 
$pass = '';     
$db   = 'animedpm';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("<h1>Erro Crítico na Ligação com o Banco de Dados</h1>
         <p><strong>Mensagem do Servidor:</strong> " . $e->getMessage() . "</p>
         <p>Por favor, verifique se o MySQL está ligado no XAMPP e se o banco de dados 'animedpm' foi criado corretamente no phpMyAdmin.</p>");
}
?>