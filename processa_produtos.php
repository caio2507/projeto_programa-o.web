<?php
// ARQUIVO DE PROCESSAMENTO: processa_produtos.php
// Lógica para INSERT, UPDATE e DELETE

require_once "admin/config.inc.php";

// Captura a ação desejada na URL (?acao=...)
$acao = isset($_GET['acao']) ? $_GET['acao'] : '';

// -----------------------------------------------------------
// CREATE (INSERIR)
// -----------------------------------------------------------
if ($acao == 'inserir') {
    // Captura e TRATA os dados (usando mysqli_real_escape_string para segurança)
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    // Garante que preço e estoque sejam numéricos
    $preco = (float)$_POST['preco']; 
    $estoque = (int)$_POST['estoque'];

    // Monta a query INSERT
    $sql = "INSERT INTO produtos (nome, descricao, preco, estoque) 
            VALUES ('$nome', '$descricao', $preco, $estoque)";

    if (mysqli_query($conexao, $sql)) {
        header("Location: index.php?pg=listar_produtos");
        exit();
    } else {
        die("Erro ao inserir produto: " . mysqli_error($conexao));
    }
}

// -----------------------------------------------------------
// UPDATE (EDITAR)
// -----------------------------------------------------------
elseif ($acao == 'editar') {
    // Captura ID e TRATA dados
    $id_produto = (int)$_GET['id'];
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    $preco = (float)$_POST['preco'];
    $estoque = (int)$_POST['estoque'];

    // Monta a query UPDATE (ATENÇÃO ao WHERE id!)
    $sql = "UPDATE produtos SET 
            nome = '$nome', 
            descricao = '$descricao', 
            preco = $preco, 
            estoque = $estoque 
            WHERE id = $id_produto";

    if (mysqli_query($conexao, $sql)) {
        header("Location: index.php?pg=listar_produtos");
        exit();
    } else {
        die("Erro ao atualizar produto: " . mysqli_error($conexao));
    }
}

// -----------------------------------------------------------
// DELETE (DELETAR)
// -----------------------------------------------------------
elseif ($acao == 'deletar') {
    // Captura ID
    $id_produto = (int)$_GET['id'];

    // Monta a query DELETE (ATENÇÃO ao WHERE id!)
    $sql = "DELETE FROM produtos WHERE id = $id_produto";

    if (mysqli_query($conexao, $sql)) {
        header("Location: index.php?pg=listar_produtos");
        exit();
    } else {
        die("Erro ao deletar produto: " . mysqli_error($conexao));
    }
}

// Redireciona se a página for acessada sem ação
header("Location: index.php?pg=listar_produtos");
exit();
?>