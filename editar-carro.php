<?php
$sql = "SELECT * FROM carros WHERE id_carro=".$_REQUEST['id'];
$res = $conn->query($sql);
$row = $res->fetch();
?>
<h3>Editar Veículo</h3>
<form action="?page=salvar-carro" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_carro" value="<?php print $row['id_carro'];?>">
    
    <div class="mb-3">
        <label>Proprietário</label>
        <select name="id_cliente" class="form-select">
            <?php
            $res_cli = $conn->query("SELECT * FROM clientes");
            while($cli = $res_cli->fetch()){
                $selected = ($cli['id_cliente'] == $row['id_cliente'])? "selected" : "";
                print "<option value='".$cli['id_cliente']."' $selected>".$cli['nome']."</option>";
            }
           ?>
        </select>
    </div>
    
    <div class="row">
        <div class="col-md-4"><label>Marca</label><input type="text" name="marca" value="<?php print $row['marca'];?>" class="form-control"></div>
        <div class="col-md-4"><label>Modelo</label><input type="text" name="modelo" value="<?php print $row['modelo'];?>" class="form-control"></div>
        <div class="col-md-4"><label>Placa</label><input type="text" name="placa" value="<?php print $row['placa'];?>" class="form-control"></div>
    </div>
    <br>
    <button type="submit" class="btn btn-success">Atualizar</button>
</form>