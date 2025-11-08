<?php
header('Content-Type: application/json');
// PHP e conexão com MySQL (mysqli)
include 'conexao.php'; // Inclui a conexão

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$avatar_path = null;
$upload_dir = 'uploads/';

// CRITÉRIO: Manipulação de formulários e upload de arquivos ($_POST, $_FILES)
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['avatar'];
    $file_tmp = $file['tmp_name'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Garante um nome de arquivo único para evitar conflitos
    $new_file_name = uniqid('avatar_') . '.' . $file_ext;
    $dest_path = $upload_dir . $new_file_name;
    
    // Cria a pasta 'uploads/' se não existir (melhora a robustez)
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (move_uploaded_file($file_tmp, $dest_path)) {
        $avatar_path = $dest_path; // Salva o caminho relativo
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao fazer upload da imagem.']);
        $conn->close();
        exit();
    }
}

// Validação básica
if (empty($nome) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Nome e Email são obrigatórios.']);
    $conn->close();
    exit();
}

// Inserção no Banco de Dados (Segurança com Prepared Statements)
$sql = "INSERT INTO usuarios (nome, email, avatar) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Erro na preparação da query: ' . $conn->error]);
    $conn->close();
    exit();
}

$stmt->bind_param("sss", $nome, $email, $avatar_path);

if ($stmt->execute()) {
    // Retorno de dados em formato JSON (Critério)
    echo json_encode(['success' => true, 'message' => 'Usuário cadastrado com sucesso!']);
} else {
    // Verifica erro de e-mail duplicado (UNIQUE constraint)
    if ($conn->errno == 1062) {
        echo json_encode(['success' => false, 'message' => 'Erro: Este E-mail já está cadastrado.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar: ' . $stmt->error]);
    }
}

$stmt->close();
$conn->close();
?>