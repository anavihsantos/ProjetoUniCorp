<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");

if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = trim($_POST['role'] ?? '');

if (empty($name) || empty($email) || empty($password) || empty($role)) {
    echo json_encode(["erro" => "Todos os campos são obrigatórios."]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["erro" => "E-mail já cadastrado."]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

$senhaHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, papel) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $senhaHash, $role);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true, "mensagem" => "Usuário criado com sucesso."]);
} else {
    echo json_encode(["erro" => "Erro ao criar usuário: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
