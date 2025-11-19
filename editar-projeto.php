<?php
$row = $conn->query("SELECT * FROM projetos WHERE id_projeto=".$_REQUEST['id'])->fetch();
?>
<h3>Gerenciar Projeto #<?php print $row['id_projeto'];?></h3>
<form action="?page=salvar-projeto" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_projeto" value="<?php print $row['id_projeto'];?>">
    
    <div class="mb-3">
        <label>Título</label>
        <input type="text" name="titulo" value="<?php print $row['titulo_projeto'];?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Status Atual</label>
        <select name="status" class="form-select">
            <option value="orcamento" <?php print ($row['status']=='orcamento')?'selected':'';?>>Em Orçamento</option>
            <option value="em_execucao" <?php print ($row['status']=='em_execucao')?'selected':'';?>>Em Execução (Oficina)</option>
            <option value="dyno_tuning" <?php print ($row['status']=='dyno_tuning')?'selected':'';?>>Dinamômetro (Acerto)</option>
            <option value="finalizado" <?php print ($row['status']=='finalizado')?'selected':'';?>>Finalizado/Entregue</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"><?php print $row['descricao_detalhada'];?></textarea>
    </div>

    <button class="btn btn-primary">Atualizar Status</button>
</form>