<?php
$sql = "SELECT * FROM servicos WHERE id_servico=". $_REQUEST['id'];
$res = $conn->query($sql);
$row = $res->fetch();
?>
<h3>Editar Serviço</h3>
<form action="?page=salvar-servico" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_servico" value="<?php print $row['id_servico'];?>">
    
    <div class="mb-3">
        <label>Nome/Descrição do Serviço</label>
        <input type="text" name="nome_servico" value="<?php print $row['nome_servico'];?>" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Valor da Hora Base (R$)</label>
        <input type="number" step="0.01" name="valor_hora" value="<?php print $row['valor_hora'];?>" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Atualizar Serviço</button>
</form>