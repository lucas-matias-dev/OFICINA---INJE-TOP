<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-clipboard-list"></i> Projetos em Andamento</h3>
    <a href="?page=cadastrar-projeto" class="btn btn-success">
        <i class="fas fa-plus-circle"></i> Novo Projeto
    </a>
</div>

<?php
    $sql = "SELECT p.*, c.modelo, c.placa 
            FROM projetos p 
            INNER JOIN carros c ON p.id_carro = c.id_carro
            ORDER BY p.id_projeto DESC"; // Mais recentes primeiro
            
    $stmt = $conn->query($sql);
    $qtd = $stmt->rowCount();

    if($qtd > 0){
        print "<div class='table-responsive'>";
        print "<table class='table table-hover table-bordered align-middle'>";
        print "<thead class='table-dark'><tr>";
        print "<th width='5%'>#</th>";
        print "<th>Projeto</th>";
        print "<th>Veículo</th>";
        print "<th>Início</th>";
        print "<th class='text-center'>Status</th>";
        print "<th width='15%' class='text-center'>Ações</th>";
        print "</tr></thead>";
        print "<tbody>";
        
        while($row = $stmt->fetch()){
            // Lógica de Badges para Status (Mantida e ajustada visualmente)
            $status = $row['status'];
            $cor = 'secondary'; // Padrão
            
            if($status == 'em_execucao') $cor = 'primary';
            if($status == 'dyno_tuning') $cor = 'warning text-dark'; // Ajuste visual para Dyno
            if($status == 'finalizado') $cor = 'success';
            
            // Tratamento do texto do status (remove underline)
            $status_label = strtoupper(str_replace('_', ' ', $status));

            print "<tr>";
            print "<td>". $row['id_projeto']. "</td>";
            
            // Título em negrito
            print "<td class='fw-bold'>". $row['titulo_projeto']. "</td>";
            
            // Modelo normal, placa menor e cinza
            print "<td>". $row['modelo']. " <br><small class='text-muted'>". $row['placa']. "</small></td>";
            
            print "<td>". date('d/m/Y', strtotime($row['data_inicio'])). "</td>";
            
            // Badge centralizado
            print "<td class='text-center'><span class='badge bg-$cor'>$status_label</span></td>";
            
            print "<td class='text-center'>
                    <button onclick=\"location.href='?page=editar-projeto&id=".$row['id_projeto']."';\" class='btn btn-primary btn-sm me-1' title='Gerenciar Projeto'>
                        <i class='fas fa-tasks'></i>
                    </button>
                    
                    <button onclick=\"if(confirm('Tem certeza que deseja excluir o projeto ".$row['titulo_projeto']."?')){location.href='?page=salvar-projeto&acao=excluir&id=".$row['id_projeto']."';}else{false;}\" class='btn btn-danger btn-sm' title='Excluir'>
                        <i class='fas fa-trash'></i>
                    </button>
                   </td>";
            print "</tr>";
        }
        print "</tbody></table></div>";
        print "<p class='text-muted'>Total de projetos: <b>$qtd</b></p>";
    } else {
        print "<div class='alert alert-info'><i class='fas fa-info-circle'></i> Nenhum projeto em andamento encontrado.</div>";
    }
?>