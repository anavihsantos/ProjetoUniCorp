<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$id = $_POST['id'];

$sql = "DELETE FROM cursos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => "Curso excluído com sucesso"]);
} else {
    echo json_encode(["erro" => "Erro ao excluir curso"]);
}

$conn->close();
?>
