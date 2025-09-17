<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");

if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    echo json_encode(["erro" => "ID inválido"]);
    exit;
}

$sql = "SELECT id, nome, descricao, status FROM cursos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $curso = $result->fetch_assoc();
    echo json_encode($curso);
} else {
    echo json_encode(["erro" => "Curso não encontrado"]);
}

$conn->close();
?>
