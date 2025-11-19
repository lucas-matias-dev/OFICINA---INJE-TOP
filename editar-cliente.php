<?php
// Busca os dados do cliente selecionado para preencher o formulário
$sql = "SELECT * FROM clientes WHERE id_cliente = ". $_REQUEST['id_cliente'];
$res = $conn->query($sql);
$row = $res->fetch();
?>
<h3>Editar Cliente</h3>
<form action="?page=salvar-cliente" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_cliente" value="<?php print $row['id_cliente'];?>">
    
    <div class="mb-3">
        <label>Nome Completo</label>
        <input type="text" name="nome" value="<?php print $row['nome'];?>" class="form-control" required>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label>CPF/CNPJ</label>
            <input type="text" name="cpf_cnpj" value="<?php print $row['cpf_cnpj'];?>" class="form-control" required>
        </div>
        <div class="col">
            <label>Telefone</label>
            <input type="text" name="telefone" value="<?php print $row['telefone'];?>" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>E-mail</label>
        <input type="email" name="email" value="<?php print $row['email'];?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Endereço</label>
        <input type="text" name="endereco" value="<?php print $row['endereco'];?>" class="form-control">
    </div>
    <button class="btn btn-primary">Atualizar Dados</button>
</form>