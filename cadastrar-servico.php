<h3>Cadastrar Novo Serviço</h3>
<form action="?page=salvar-servico" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Nome/Descrição do Serviço</label>
        <input type="text" name="nome_servico" class="form-control" required placeholder="Ex: Instalação de Intercooler">
    </div>
    
    <div class="mb-3">
        <label>Valor da Hora Base (R$)</label>
        <input type="number" step="0.01" name="valor_hora" class="form-control" required placeholder="0.00">
    </div>
    
    <button type="submit" class="btn btn-success">Salvar Serviço</button>
</form>
