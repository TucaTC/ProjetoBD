<?php
include("../conexao.php");
// CREATE
if(isset($_POST['salvar'])){
$nome = $_POST['nome'];
$professor = $_POST['professor'];
mysqli_query($conn, "INSERT INTO curso (nome, professor_id) VALUES ('$nome', 
$professor)");
}
// DELETE
if(isset($_GET['deletar'])){
$id = $_GET['deletar'];
mysqli_query($conn, "DELETE FROM curso WHERE id=$id");
}
// EDITAR
$editar = null;
if(isset($_GET['editar'])){
$id = $_GET['editar'];
$result = mysqli_query($conn, "SELECT * FROM curso WHERE id=$id");
$editar = mysqli_fetch_assoc($result);
}
// UPDATE
if(isset($_POST['atualizar'])){
7;
$id = $_POST['id'];
$nome = $_POST['nome'];
$professor = $_POST['professor'];
mysqli_query($conn, "UPDATE curso SET nome='$nome', professor_id=$professor WHERE
id=$id");
}
?>