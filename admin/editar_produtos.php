<?php
require_once "admin/config.inc.php";

// 1. Obtém o ID do produto a ser editado via GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div class='alert alert-danger'>ID do produto não especificado para edição.</div>");
}
$id_produto = (int)$_GET['id'];

// 2. Busca os dados atuais do produto (SELECT com WHERE)
$sql_select = "SELECT * FROM produtos WHERE id = $id_produto";
$resultado = mysqli_query($conexao, $sql_select);

if (mysqli_num_rows($resultado) == 0) {
    die("<div class='alert alert-danger'>Produto não encontrado.</div>");
}

$dados = mysqli_fetch_assoc($resultado);

echo "<h1>Editar Produto: " . $dados['nome'] . "</h1>";
?>

<form method="POST" action="processa_produtos.php?acao=editar&id=<?=$dados['id']?>">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Produto:</label>
        <input type="text" class="form-control" id="nome" name="nome" value="<?=$dados['nome']?>" required>
    </div>
    
    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição:</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="3"><?=$dados['descricao']?></textarea>
    </div>
    
    <div class="mb-3">
        <label for="preco" class="form-label">Preço (R$):</label>
        <input type="number" step="0.01" class="form-control" id="preco" name="preco" value="<?=$dados['preco']?>" required>
    </div>
    
    <div class="mb-3">
        <label for="estoque" class="form-label">Estoque:</label>
        <input type="number" class="form-control" id="estoque" name="estoque" value="<?=$dados['estoque']?>" required>
    </div>

    <button type="submit" class="btn btn-warning">Atualizar Produto</button>
    <a href="?pg=listar_produtos" class="btn btn-secondary">Cancelar</a>
</form>