<h3>Nova Peça de Performance</h3>

<!-- Adicionado enctype para permitir upload -->
<form action="?page=salvar-peca" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Nome da Peça</label>
        <input type="text" name="nome_peca" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Fabricante</label>
        <input type="text" name="fabricante" class="form-control">
    </div>
    
    <div class="row">
        <div class="col">
            <label>Qtd Estoque</label>
            <input type="number" name="qtd" class="form-control">
        </div>
        <div class="col">
            <label>Preço Venda</label>
            <input type="text" name="preco" class="form-control" placeholder="0.00">
        </div>
    </div>

    <!-- Novo campo de Foto -->
    <div class="mt-3 mb-3">
        <label>Foto da Peça (Opcional)</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    
    <br>
    <button class="btn btn-primary">Salvar</button>
</form>