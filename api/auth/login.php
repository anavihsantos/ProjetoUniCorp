<?php
session_start();
header('Content-Type: application/json');

include '../../db/conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (!$email || !$senha) {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Campos e-mail e senha obrigatórios'
    ]);
    exit;
}

$sql = "SELECT * FROM usuarios WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($usuario && ($usuario['senha']) == $senha) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_papel'] = $usuario['papel'];

    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Usuário autenticado com sucesso',
        'papel' => $usuario['papel']
    ]);
} else {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'E-mail ou senha incorretos'
    ]);
}

$stmt->close();
$conn->close();
?>
