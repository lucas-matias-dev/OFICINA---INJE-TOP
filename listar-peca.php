<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-cogs"></i> Estoque de Peças</h3>
    <a href="?page=cadastrar-peca" class="btn btn-success">
        <i class="fas fa-plus-circle"></i> Nova Peça
    </a>
</div>

<?php
    $sql = "SELECT * FROM pecas ORDER BY id_peca DESC";
    $stmt = $conn->query($sql);
    $qtd = $stmt->rowCount();

    if($qtd > 0){
        print "<div class='table-responsive'>";
        print "<table class='table table-hover table-bordered align-middle'>";
        print "<thead class='table-dark'><tr>";
        print "<th width='80' class='text-center'><i class='fas fa-camera'></i></th>"; // Coluna Foto
        print "<th width='5%'>#</th>";
        print "<th>Peça</th>";
        print "<th>Fabricante</th>";
        print "<th class='text-center'>Estoque</th>";
        print "<th>Preço (R$)</th>";
        print "<th width='15%' class='text-center'>Ações</th>";
        print "</tr></thead>";
        print "<tbody>";
        
        while($row = $stmt->fetch()){
            // --- Lógica da Imagem ---
            $foto_html = "";
            $caminho = $row['foto_peca']; // Assumindo 'foto_peca' no singular

            if(!empty($caminho) && file_exists($caminho)){
                $foto_html = "<img src='{$caminho}' width='60' height='50' class='rounded' style='object-fit: cover; border: 1px solid #ccc;'>";
            } else {
                $foto_html = "<i class='fas fa-cog fa-2x text-secondary opacity-50'></i>";
            }

            print "<tr>";
            print "<td class='text-center bg-light'>{$foto_html}</td>"; // Exibe a foto
            print "<td>". $row['id_peca']. "</td>";
            print "<td class='fw-bold'>". $row['nome_peca']. "</td>";
            print "<td class='text-muted'>". $row['fabricante']. "</td>";
            print "<td class='text-center'>". $row['quantidade_estoque']. "</td>";
            print "<td class='text-success fw-bold'>R$ ".number_format($row['preco_venda'], 2, ',', '.')."</td>";
            
            print "<td class='text-center'>
                    <button onclick=\"location.href='?page=editar-peca&id=".$row['id_peca']."';\" class='btn btn-primary btn-sm me-1' title='Editar'>
                        <i class='fas fa-edit'></i>
                    </button>
                    
                    <button onclick=\"if(confirm('Tem certeza que deseja excluir a peça ".$row['nome_peca']."?')){location.href='?page=salvar-peca&acao=excluir&id=".$row['id_peca']."';}else{false;}\" class='btn btn-danger btn-sm' title='Excluir'>
                        <i class='fas fa-trash'></i>
                    </button>
                   </td>";
            print "</tr>";
        }
        print "</tbody></table></div>";
        print "<p class='text-muted'>Total de itens no estoque: <b>$qtd</b></p>";
    } else {
        print "<div class='alert alert-info'><i class='fas fa-info-circle'></i> Nenhuma peça cadastrada no estoque.</div>";
    }
?>