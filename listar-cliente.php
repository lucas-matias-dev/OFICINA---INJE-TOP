<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-users"></i> Base de Clientes</h3>
    <a href="?page=cadastrar-cliente" class="btn btn-success"><i class="fas fa-plus-circle"></i> Novo Cliente</a>
</div>

<?php
    $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC"; // Mais recentes primeiro
    $stmt = $conn->query($sql);
    $qtd = $stmt->rowCount();

    if($qtd > 0){
        print "<div class='table-responsive'>";
        print "<table class='table table-hover table-bordered align-middle'>";
        print "<thead class='table-dark'><tr>";
        print "<th width='5%'>#</th>";
        print "<th>Nome</th>";
        print "<th>CPF/CNPJ</th>";
        print "<th>Contato</th>";
        print "<th width='15%' class='text-center'>Ações</th>";
        print "</tr></thead>";
        print "<tbody>";
        
        while($row = $stmt->fetch()){
            print "<tr>";
            print "<td>". $row['id_cliente']. "</td>";
            print "<td class='fw-bold'>". $row['nome']. "</td>";
            print "<td>". $row['cpf_cnpj']. "</td>";
            print "<td>". $row['telefone']. "<br><small class='text-muted'>".$row['email']."</small></td>";
            print "<td class='text-center'>
                    <button onclick=\"location.href='?page=editar-cliente&id_cliente=".$row['id_cliente']."';\" class='btn btn-primary btn-sm me-1' title='Editar'><i class='fas fa-edit'></i></button>
                    
                    <button onclick=\"if(confirm('Tem certeza que deseja excluir o cliente ".$row['nome']."? Esta ação não pode ser desfeita.')){location.href='?page=salvar-cliente&acao=excluir&id_cliente=".$row['id_cliente']."';}else{false;}\" class='btn btn-danger btn-sm' title='Excluir'><i class='fas fa-trash'></i></button>
                   </td>";
            print "</tr>";
        }
        print "</tbody></table></div>";
        print "<p class='text-muted'>Total de registros: <b>$qtd</b></p>";
    } else {
        print "<div class='alert alert-info'><i class='fas fa-info-circle'></i> Nenhum cliente encontrado na base de dados.</div>";
    }
?>