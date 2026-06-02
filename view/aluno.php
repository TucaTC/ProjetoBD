<?php include("../controller/alunoController.php"); ?>
<?php include("../conexao.php"); ?>
<style>
    body {
        font-family: Arial;
        margin: 20px;
    }

    input,
    select {
        padding: 5px;
        margin: 5px;
    }

    button {
        padding: 5px 10px;
    }

    table {
        border-collapse: collapse;
        margin-top: 20px;
    }

    td,
    th {
        border: 1px solid #000;
        padding: 8px;
    }

    a {
        margin: 0 5px;
    }
</style>
<h2>Aluno</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">
    <input type="text" name="nome" placeholder="Nome"
        value="<?= $editar['nome'] ?? '' ?>">
    <?php if ($editar) { ?>
        <button name="atualizar">Atualizar</button>
    <?php } else { ?>
        <button name="salvar">Salvar</button>
    <?php } ?>
</form>
<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ações</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM aluno");
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td>
                <a href="?editar=<?= $row['id'] ?>">Editar</a>
                <a href="?deletar=<?= $row['id'] ?>">Excluir</a>
            </td>
        </tr>
    <?php } ?>
</table>