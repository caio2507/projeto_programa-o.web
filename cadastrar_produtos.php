<?php
    echo "<h1>Cadastrar Novo Produto</h1>";
?>

<form method="POST" action="processa_produtos.php?acao=inserir">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Produto:</label>
        <input type="text" class="form-control" id="nome" name="nome" required>
    </div>
    
    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição:</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
    </div>
    
    <div class="mb-3">
        <label for="preco" class="form-label">Preço (R$):</label>
        <input type="number" step="0.01" class="form-control" id="preco" name="preco" required>
    </div>
    
    <div class="mb-3">
        <label for="estoque" class="form-label">Estoque Inicial:</label>
        <input type="number" class="form-control" id="estoque" name="estoque" required>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Produto</button>
    <a href="?pg=listar_produtos" class="btn btn-secondary">Cancelar</a>
</form>