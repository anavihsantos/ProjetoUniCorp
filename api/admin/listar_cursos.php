<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "projetounicorp");
if ($conn->connect_error) {
    echo json_encode(["erro" => "Conexão falhou: " . $conn->connect_error]);
    exit;
}

$sql = "SELECT id, nome, descricao, status FROM cursos";
$result = $conn->query($sql);

$cursos = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cursos[] = $row;
    }
}

echo json_encode($cursos);

$conn->close();
?>
