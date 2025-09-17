<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$curso_id = intval($_POST['curso_id']);
$name = $conn->real_escape_string($_POST['name']);
$description = $conn->real_escape_string($_POST['description']);
$status = $conn->real_escape_string($_POST['status']);

$sql = "INSERT INTO topicos (curso_id, titulo, ordem, status) VALUES ($curso_id, '$name', '$description', '$status')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["erro" => "Erro ao criar tópico: " . $conn->error]);
}

$conn->close();
?>
