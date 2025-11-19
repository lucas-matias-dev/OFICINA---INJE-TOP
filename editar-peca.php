<?php
$sql = "SELECT * FROM pecas WHERE id_peca=". $_REQUEST['id'];
$res = $conn->query($sql);
$row = $res->fetch();
?>
<h3>Editar Peça</h3>
<form action="?page=salvar-peca" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_peca" value="<?php print $row['id_peca'];?>">
    
    <div class="mb-3"><label>Nome da Peça</label><input type="text" name="nome_peca" value="<?php print $row['nome_peca'];?>" class="form-control" required></div>
    <div class="mb-3"><label>Fabricante</label><input type="text" name="fabricante" value="<?php print $row['fabricante'];?>" class="form-control"></div>
    <div class="row">
        <div class="col"><label>Qtd Estoque</label><input type="number" name="qtd" value="<?php print $row['quantidade_estoque'];?>" class="form-control"></div>
        <div class="col"><label>Preço Venda</label><input type="text" name="preco" value="<?php print $row['preco_venda'];?>" class="form-control"></div>
    </div>
    <br><button class="btn btn-primary">Atualizar</button>
</form>