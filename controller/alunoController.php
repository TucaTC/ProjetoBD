<?php
include("../conexao.php");
// CREATE
if(isset($_POST['salvar'])){
$nome = $_POST['nome'];
mysqli_query($conn, "INSERT INTO aluno (nome) VALUES ('$nome')");
}
// DELETE
if(isset($_GET['deletar'])){
$id = $_GET['deletar'];
mysqli_query($conn, "DELETE FROM aluno WHERE id=$id");
}
// BUSCAR PARA EDITAR
$editar = null;
if(isset($_GET['editar'])){
$id = $_GET['editar'];
$result = mysqli_query($conn, "SELECT * FROM aluno WHERE id=$id");
$editar = mysqli_fetch_assoc($result);
}
// UPDATE
if(isset($_POST['atualizar'])){
$id = $_POST['id'];
$nome = $_POST['nome'];
mysqli_query($conn, "UPDATE aluno SET nome='$nome' WHERE id=$id");
}
?>