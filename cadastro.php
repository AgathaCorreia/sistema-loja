<?php include 'conexao.php'; ?>

<h2>Cadastro de Produto</h2>
<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Preço: <input type="number" step="0.01" name="preco"><br>
    Estoque: <input type="number" name="estoque"><br>
    <button type="submit">Cadastrar</button>
</form>

<?php
if ($_POST) {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    $sql = "INSERT INTO produtos (nome, preco, estoque)
            VALUES ('$nome', '$preco', '$estoque')";

    mysqli_query($conn, $sql);

    echo "Produto cadastrado!";
}
?>
<a href="lista.php">Ver produtos</a>
