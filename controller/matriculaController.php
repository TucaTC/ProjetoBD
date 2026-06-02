<?php
include("../conexao.php");
// CREATE
if(isset($_POST['salvar'])){
$aluno = $_POST['aluno'];
$curso = $_POST['curso'];
mysqli_query($conn, "INSERT INTO matricula (aluno_id, curso_id) VALUES ($aluno, 
$curso)");
}
// DELETE
if(isset($_GET['deletar'])){
$id = $_GET['deletar'];
mysqli_query($conn, "DELETE FROM matricula WHERE id=$id");
}
// EDITAR
$editar = null;
if(isset($_GET['editar'])){
$id = $_GET['editar'];
$result = mysqli_query($conn, "SELECT * FROM matricula WHERE id=$id");
$editar = mysqli_fetch_assoc($result);
}
// UPDATE
if(isset($_POST['atualizar'])){
$id = $_POST['id'];
$aluno = $_POST['aluno'];
$curso = $_POST['curso'];
mysqli_query($conn, "UPDATE matricula SET aluno_id=$aluno, curso_id=$curso WHERE
id=$id");
}
?>