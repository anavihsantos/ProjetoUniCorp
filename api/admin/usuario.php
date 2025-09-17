<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo json_encode(["erro" => "ID inválido."]);
    exit;
}

$stmt = $conn->prepare("SELECT id, nome, email, papel FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["erro" => "Usuário não encontrado."]);
    exit;
}

$usuario = $result->fetch_assoc();

echo json_encode($usuario);

$stmt->close();
$conn->close();
