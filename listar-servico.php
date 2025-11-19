<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-tools"></i> Catálogo de Serviços</h3>
    <a href="?page=cadastrar-servico" class="btn btn-success">
        <i class="fas fa-plus-circle"></i> Novo Serviço
    </a>
</div>

<?php
    $sql = "SELECT * FROM servicos ORDER BY id_servico DESC"; // Mais recentes primeiro
    $stmt = $conn->query($sql);
    $qtd = $stmt->rowCount();

    if($qtd > 0){
        print "<div class='table-responsive'>";
        print "<table class='table table-hover table-bordered align-middle'>";
        print "<thead class='table-dark'><tr>";
        print "<th width='5%'>#</th>";
        print "<th>Descrição do Serviço</th>";
        print "<th>Valor Hora (R$)</th>";
        print "<th width='15%' class='text-center'>Ações</th>";
        print "</tr></thead>";
        print "<tbody>";
        
        while($row = $stmt->fetch()){
            print "<tr>";
            print "<td>". $row['id_servico']. "</td>";
            
            // Descrição em negrito
            print "<td class='fw-bold'>". $row['nome_servico']. "</td>";
            
            // Preço formatado e em verde
            print "<td class='text-success'>R$ ".number_format($row['valor_hora_base'], 2, ',', '.')."</td>";
            
            print "<td class='text-center'>
                    <button onclick=\"location.href='?page=editar-servico&id=".$row['id_servico']."';\" class='btn btn-primary btn-sm me-1' title='Editar'>
                        <i class='fas fa-edit'></i>
                    </button>
                    
                    <button onclick=\"if(confirm('Tem certeza que deseja excluir o serviço ".$row['nome_servico']."?')){location.href='?page=salvar-servico&acao=excluir&id=".$row['id_servico']."';}else{false;}\" class='btn btn-danger btn-sm' title='Excluir'>
                        <i class='fas fa-trash'></i>
                    </button>
                   </td>";
            print "</tr>";
        }
        print "</tbody></table></div>";
        print "<p class='text-muted'>Total de serviços cadastrados: <b>$qtd</b></p>";
    } else {
        print "<div class='alert alert-info'><i class='fas fa-info-circle'></i> Nenhum serviço encontrado no catálogo.</div>";
    }
?>