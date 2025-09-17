<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$name = $_POST['name'];
$description = $_POST['description'];
$status = $_POST['status'];

$sql = "INSERT INTO cursos (nome, descricao, status) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $description, $status);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => "Curso criado com sucesso"]);
} else {
    echo json_encode(["erro" => "Erro ao criar curso"]);
}

$conn->close();
?>
