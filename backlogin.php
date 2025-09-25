<?php
include("./conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cpf"]) && isset($_POST["senha"])) {

    $cpf = $_POST["cpf"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM tbl_userfazenda WHERE cpf = ? AND senha = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $cpf, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Login bem-sucedido
        session_start();
        $_SESSION["id"] = $row["id"]; 
        $_SESSION["cpf"] = $row["cpf"]; 
        $_SESSION["nome"] = $row["nome"]; 
        header("Location: index.php");
        exit();
    } else {
        header("Location: login.php?erro=1");
        exit();
    }
} else {
    header("Location: login.php?erro=2");
    exit();
}
