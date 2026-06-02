<?php include("../controller/matriculaController.php"); ?>
<?php include("../conexao.php"); ?>
<style>
body{ font-family: Arial; margin: 20px; }
input, select{ padding:5px; margin:5px; }
button{ padding:5px 10px; }
table{ border-collapse: collapse; margin-top:20px; }
td, th{ border:1px solid #000; padding:8px; }
</style>
<h2>Matrícula</h2>
<form method="POST">
<input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">
<select name="aluno">
<?php
$alunos = mysqli_query($conn, "SELECT * FROM aluno");
while($a = mysqli_fetch_assoc($alunos)){
$selected = ($editar && $editar['aluno_id'] == $a['id']) ? "selected" :
"";
echo "<option value='{$a['id']}' $selected>{$a['nome']}</option>";
}
?>
</select>
<select name="curso">
<?php
$cursos = mysqli_query($conn, "SELECT * FROM curso");
while($c = mysqli_fetch_assoc($cursos)){
$selected = ($editar && $editar['curso_id'] == $c['id']) ? "selected" :
"";
12;
echo "<option value='{$c['id']}' $selected>{$c['nome']}</option>";
}
?>
</select>
<?php if($editar){ ?>
<button name="atualizar">Atualizar</button>
<?php } else { ?>
<button name="salvar">Matricular</button>
<?php } ?>
</form>
<table>
<tr><th>ID</th><th>Aluno</th><th>Curso</th><th>Ações</th></tr>
<?php
$result = mysqli_query($conn, "
SELECT matricula.id, aluno.nome as aluno, curso.nome as curso
FROM matricula
JOIN aluno ON matricula.aluno_id = aluno.id
JOIN curso ON matricula.curso_id = curso.id
");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['aluno'] ?></td>
<td><?= $row['curso'] ?></td>
<td>
<a href="?editar=<?= $row['id'] ?>">Editar</a>
<a href="?deletar=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php } ?>
</table>