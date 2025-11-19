<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $sql = "INSERT INTO projetos (id_carro, titulo_projeto, descricao_detalhada, data_inicio, data_previsao_fim, status) 
                VALUES (:idc, :tit, :desc, :ini, :fim, 'orcamento')";
        $stmt = $conn->prepare($sql);
        
        // FIXED: Added [ ], removed comma, and added ':idc'
        $stmt->execute([
            ':idc' => $_POST['id_carro'], // Make sure your form has a <select> or input named 'id_carro'
            ':tit' => $_POST['titulo'],
            ':desc' => $_POST['descricao'],
            ':ini' => $_POST['data_inicio'], 
            ':fim' => $_POST['data_fim']
        ]);
        
        print "<script>location.href='?page=listar-projeto';</script>";
        break;

    case 'editar':
        $sql = "UPDATE projetos SET titulo_projeto=:tit, status=:st, descricao_detalhada=:desc WHERE id_projeto=:id";
        $stmt = $conn->prepare($sql);
        
        // FIXED: Added [ ], removed comma, and added ':tit'
        $stmt->execute([
            ':tit' => $_POST['titulo'],   // This was missing!
            ':st'  => $_POST['status'], 
            ':desc'=> $_POST['descricao'], 
            ':id'  => $_POST['id_projeto']
        ]);
        
        print "<script>location.href='?page=listar-projeto';</script>";
        break;

    case 'excluir':
        // FIXED: Switched to prepared statement for security
        $sql = "DELETE FROM projetos WHERE id_projeto = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $_REQUEST['id']]);
        
        print "<script>location.href='?page=listar-projeto';</script>";
        break;
}
?>