<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    echo json_encode(["erro" => "ID inválido."]);
    exit;
}

// Impedir que o usuário logado delete a si mesmo
if ($id == $_SESSION['usuario_id']) {
    echo json_encode(["erro" => "Você não pode excluir sua própria conta enquanto estiver logado."]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["erro" => "Erro ao deletar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
exit;
