<?php include 'conexao.php';

$id = $_GET['id'];
?>

<h2>Venda</h2>

<form method="POST">
    Quantidade: <input type="number" name="qtd">
    <button type="submit">Vender</button>
</form>

<?php
if ($_POST) {
    $qtd = $_POST['qtd'];

    $sql = "SELECT estoque FROM produtos WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $produto = mysqli_fetch_assoc($result);

    if ($produto['estoque'] >= $qtd) {
        $novo = $produto['estoque'] - $qtd;

        $update = "UPDATE produtos SET estoque = $novo WHERE id = $id";
        mysqli_query($conn, $update);

        echo "Venda realizada!";
    } else {
        echo "Estoque insuficiente!";
    }
}
?>
<a href="lista.php">Voltar</a>
