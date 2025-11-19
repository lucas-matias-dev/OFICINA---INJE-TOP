<h3>Cadastrar Veículo</h3>

<form action="?page=salvar-carro" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Proprietário *</label>
        <select name="id_cliente" class="form-select" required>
            <option value="">Selecione...</option>
            <?php
            $res = $conn->query("SELECT * FROM clientes ORDER BY nome");
            while($cli = $res->fetch()){
                print "<option value='".$cli['id_cliente']."'>".$cli['nome']." (".$cli['cpf_cnpj'].")</option>";
            }
            ?>
        </select>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Modelo</label>
            <input type="text" name="modelo" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Ano Modelo</label>
            <input type="number" name="ano_modelo" class="form-control">
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Placa</label>
            <input type="text" name="placa" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Motorização</label>
            <input type="text" name="motorizacao" class="form-control">
        </div>
    </div>

    <div class="mb-3">
        <label>Foto do Veículo (Opcional)</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>