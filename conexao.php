<?php
$conn  = mysqli_connect("localhost", "root", "", "fazenda");

if ($conn->connect_error) {
    die("Falha na conexao: " . $conn->connect_error);
}
