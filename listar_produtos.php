<?php
// Inclui a conexão
require_once "admin/config.inc.php";

echo "<h1>Produtos Cadastrados</h1>";
// Botão para Cadastrar (CREATE)
echo "<p><a href='?pg=cadastrar_produtos' class='btn btn-success'>+ Cadastrar Novo Produto</a></p>";

// Query SELECT para listar todos os registros
$sql = "SELECT id, nome, preco, estoque FROM produtos ORDER BY nome ASC";
$resultado = mysqli_query($conexao, $sql);

if(mysqli_num_rows($resultado) > 0){
?>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php
        while($dados = mysqli_fetch_array($resultado)){
    ?>
        <tr>
            <td><?=$dados['id']?></td>
            <td><?=$dados['nome']?></td>
            <td>R$ <?=number_format($dados['preco'], 2, ',', '.')?></td>
            <td><?=$dados['estoque']?></td>
            <td>
                <a href="?pg=editar_produtos&id=<?=$dados['id']?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="processa_produtos.php?acao=deletar&id=<?=$dados['id']?>" 
                   class="btn btn-sm btn-danger" 
                   onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
            </td>
        </tr>
    <?php
        }
    ?>
    </tbody>
</table>
<?php
    }else{
        echo "<div class='alert alert-info'>Nenhum produto cadastrado no momento.</div>";
    }
?>