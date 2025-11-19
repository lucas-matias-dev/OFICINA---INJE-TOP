<h3>Abrir Novo Projeto</h3>
<form action="?page=salvar-projeto" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Selecione o Veículo *</label>
        <select name="id_carro" class="form-select" required>
            <option value="">Escolha um carro...</option>
            <?php
            // Traz o carro junto com o nome do dono para facilitar a escolha
            $sql = "SELECT c.id_carro, c.modelo, c.placa, cl.nome FROM carros c 
                    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente";
            $res = $conn->query($sql);
            while($c = $res->fetch()){
                print "<option value='".$c['id_carro']."'>".$c['modelo']." - ".$c['placa']." (".$c['nome'].")</option>";
            }
           ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Título do Projeto (Ex: Stage 2 Golf GTI)</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="row mb-3">
        <div class="col"><label>Data Início</label><input type="date" name="data_inicio" class="form-control" required></div>
        <div class="col"><label>Previsão Fim</label><input type="date" name="data_fim" class="form-control"></div>
    </div>

    <div class="mb-3">
        <label>Descrição Detalhada</label>
        <textarea name="descricao" class="form-control" rows="3"></textarea>
    </div>

    <button class="btn btn-success">Criar Projeto</button>
</form>