<?php
header('Content-Type: application/json');
include 'conexao.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    $conn->close();
    exit();
}


$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'ID do usuário não fornecido.']);
    $conn->close();
    exit();
}


$sql_select = "SELECT avatar FROM usuarios WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();

if ($result_select->num_rows > 0) {
    $row = $result_select->fetch_assoc();
    $avatar_path = $row['avatar'];

    $sql_delete = "DELETE FROM usuarios WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    
    if (!$stmt_delete) {
        echo json_encode(['success' => false, 'message' => 'Erro na preparação da query de exclusão: ' . $conn->error]);
        $conn->close();
        exit();
    }

    $stmt_delete->bind_param("i", $id);

    if ($stmt_delete->execute()) {
   
        if ($avatar_path && file_exists($avatar_path)) {
            unlink($avatar_path);
        }
        
        echo json_encode(['success' => true, 'message' => 'Usuário e avatar excluídos com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir usuário: ' . $stmt_delete->error]);
    }
    
    $stmt_delete->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Usuário não encontrado.']);
}

$stmt_select->close();
$conn->close();
?>