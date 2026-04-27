<?php include 'conexao.php'; ?>

<h2>Lista de Produtos</h2>

<form method="GET">
    Buscar: <input type="text" name="busca">
    <button type="submit">Pesquisar</button>
</form>

<?php
$busca = isset($_GET['busca']) ? $_GET['busca'] : "";

$sql = "SELECT * FROM produtos WHERE nome LIKE '%$busca%'";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']} <br>";
    echo "Nome: {$row['nome']} <br>";
    echo "Preço: {$row['preco']} <br>";
    echo "Estoque: {$row['estoque']} <br>";
    echo "<a href='venda.php?id={$row['id']}'>Vender</a>";
    echo "<hr>";
}
?>
<a href="cadastro.php">Cadastrar novo produto</a>
