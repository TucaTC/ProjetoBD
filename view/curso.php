<?php include("../controller/cursoController.php"); ?>
<?php include("../conexao.php"); ?>
<style>
body{ font-family: Arial; margin: 20px; }
input, select{ padding:5px; margin:5px; }
button{ padding:5px 10px; }
table{ border-collapse: collapse; margin-top:20px; }
td, th{ border:1px solid #000; padding:8px; }
</style>
<h2>Curso</h2>
<form method="POST">
<input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">
<input type="text" name="nome" placeholder="Curso"
value="<?= $editar['nome'] ?? '' ?>">
<select name="professor">
<?php
$prof = mysqli_query($conn, "SELECT * FROM professor");
while($p = mysqli_fetch_assoc($prof)){
$selected = ($editar && $editar['professor_id'] == $p['id']) ? "selected"
: "";
echo "<option value='{$p['id']}' $selected>{$p['nome']}</option>";
}
?>
</select>
<?php if($editar){ ?>
<button name="atualizar">Atualizar</button>
<?php } else { ?>
<button name="salvar">Salvar</button>
<?php } ?>
</form>
<table>
<tr><th>ID</th><th>Curso</th><th>Professor</th><th>Ações</th></tr>
<?php
$result = mysqli_query($conn, "
SELECT curso.id, curso.nome as curso, professor.nome as professor
FROM curso
JOIN professor ON curso.professor_id = professor.id
");
while($row = mysqli_fetch_assoc($result)){
11
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['curso'] ?></td>
<td><?= $row['professor'] ?></td>
<td>
<a href="?editar=<?= $row['id'] ?>">Editar</a>
<a href="?deletar=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php } ?>
</table>
