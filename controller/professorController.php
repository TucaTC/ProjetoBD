<?php
include("../conexao.php");
// CREATE
if(isset($_POST['salvar'])){
$nome = $_POST['nome'];
mysqli_query($conn, "INSERT INTO professor (nome) VALUES ('$nome')");
}
// DELETE
if(isset($_GET['deletar'])){
$id = $_GET['deletar'];
6;
mysqli_query($conn, "DELETE FROM professor WHERE id=$id");
}
// EDITAR
$editar = null;
if(isset($_GET['editar'])){
$id = $_GET['editar'];
$result = mysqli_query($conn, "SELECT * FROM professor WHERE id=$id");
$editar = mysqli_fetch_assoc($result);
}
// UPDATE
if(isset($_POST['atualizar'])){
$id = $_POST['id'];
$nome = $_POST['nome'];
mysqli_query($conn, "UPDATE professor SET nome='$nome' WHERE id=$id");
}
?>