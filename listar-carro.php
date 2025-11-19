<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-car"></i> Veículos em Preparação</h3>
    <a href="?page=cadastrar-carro" class="btn btn-success">
        <i class="fas fa-plus-circle"></i> Novo Carro
    </a>
</div>

<?php
    $sql = "SELECT c.*, cl.nome as dono FROM carros c 
            INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
            ORDER BY c.id_carro DESC";
    
    $stmt = $conn->query($sql);
    $qtd = $stmt->rowCount();

    if($qtd > 0){
        print "<div class='table-responsive'>";
        print "<table class='table table-hover table-bordered align-middle'>";
        print "<thead class='table-dark'><tr>";
        print "<th width='80'>Foto</th>";
        print "<th>Marca/Modelo</th>";
        print "<th>Placa</th>";
        print "<th>Motorização</th>";
        print "<th>Proprietário</th>";
        print "<th width='15%' class='text-center'>Ações</th>";
        print "</tr></thead>";
        print "<tbody>";
        
        while($row = $stmt->fetch()){
            // VERIFICAÇÃO ATUALIZADA: foto_carro
            $foto_html = "";
            if(!empty($row['foto_carro']) && file_exists($row['foto_carro'])){
                $foto_html = "<img src='".$row['foto_carro']."' width='60' height='50' class='rounded' style='object-fit: cover;'>";
            } else {
                $foto_html = "<i class='fas fa-car fa-2x text-black-50'></i>";
            }

            print "<tr>";
            print "<td class='text-center bg-light'>" . $foto_html . "</td>";
            print "<td class='fw-bold'>" . $row['marca'] . " " . $row['modelo'] . " <small class='text-muted fw-normal'>(" . $row['ano_modelo'] . ")</small></td>";
            print "<td>" . $row['placa'] . "</td>";
            print "<td>" . $row['motorizacao'] . "</td>";
            print "<td>" . $row['dono'] . "</td>";
            
            print "<td class='text-center'>
                    <button onclick=\"location.href='?page=editar-carro&id=".$row['id_carro']."';\" class='btn btn-primary btn-sm me-1'><i class='fas fa-edit'></i></button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar-carro&acao=excluir&id=".$row['id_carro']."';}\" class='btn btn-danger btn-sm'><i class='fas fa-trash'></i></button>
                   </td>";
            print "</tr>";
        }
        print "</tbody></table></div>";
        print "<p class='text-muted'>Total de veículos: <b>$qtd</b></p>";
    } else {
        print "<div class='alert alert-info'>Nenhum veículo encontrado.</div>";
    }
?>