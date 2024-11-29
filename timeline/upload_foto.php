<?php
session_start();
$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);// Inclua a conexão com o banco de dados

// Verifica se o usuário está logado
if (!isset($_SESSION['nickname'])) {
    die("Acesso negado. Faça login primeiro.");
}

$nickname = $_SESSION['nickname'];

// Verifica se o arquivo foi enviado
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $foto = $_FILES['foto'];
    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
    $extensao = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

    // Valida a extensão
    if (!in_array($extensao, $extensoes_permitidas)) {
        die("Formato de arquivo inválido. Use JPG, PNG ou GIF.");
    }

    // Define o nome e o caminho do arquivo
    $novo_nome = uniqid() . '.' . $extensao;
    $caminho = 'imagens/' . $novo_nome;

    // Move o arquivo para o diretório de uploads
    if (move_uploaded_file($_FILES["foto"]['tmp_name'], $caminho)) {
        // Atualiza o caminho da foto no banco de dados
        $sql = "UPDATE usuario SET foto = ? WHERE nickname_usu = ?";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(1, $novo_nome);
        $stmt->bindParam(2, $nickname);

        if ($stmt->execute()) {
            header("location: perfil.php");
        } else {
            echo "Erro ao atualizar a foto no banco de dados.";
        }
    } else {
        echo "Erro ao salvar o arquivo.";
    }
} else {
    echo "Nenhum arquivo enviado ou erro no upload.";
}
?>