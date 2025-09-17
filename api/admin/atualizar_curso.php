<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");

if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$status = $_POST['status'];

$sql = "UPDATE cursos SET nome = ?, descricao = ?, status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $name, $description, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => "Curso atualizado com sucesso"]);
} else {
    echo json_encode(["erro" => "Erro ao atualizar curso"]);
}

$conn->close();
?>