<?php

$host = 'localhost';
$dbname = 'gestion_usuarios';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle delete
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(['id' => $id]);
        header("Location: index.php");
        exit;
    }

    // Fetch user for edit
    $usuario_edit = null;
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(['id' => $id]);
        $usuario_edit = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Handle POST for add or update
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];

        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update
            $id = $_POST['id'];
            $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute(['nombre' => $nombre, 'email' => $email, 'id' => $id]);
        } else {
            // Insert
            $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute(['nombre' => $nombre, 'email' => $email]);
        }

        header("Location: index.php");
        exit;
    }

    // Fetch all users
    $stmt = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
    exit;
}

require "index.view.php";
?>