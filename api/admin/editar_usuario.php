<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if ($id <= 0 || empty($name) || empty($email) || empty($role)) {
    echo json_encode(["erro" => "Dados inválidos."]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id <> ?");
$stmt->bind_param("si", $email, $id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["erro" => "Email já cadastrado para outro usuário."]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

if (!empty($password)) {
    $senhaHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ?, papel = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $senhaHash, $role, $id);
} else {
    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, papel = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $role, $id);
}

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["erro" => "Erro ao atualizar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
