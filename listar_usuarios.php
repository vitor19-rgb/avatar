<?php
header('Content-Type: application/json');
include 'conexao.php';


$sql = "SELECT id, nome, email, avatar FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

$usuarios = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
 
    echo json_encode(['success' => true, 'data' => $usuarios]);
} else {
    echo json_encode(['success' => true, 'data' => [], 'message' => 'Nenhum usuário encontrado.']);
}

$conn->close();
?>