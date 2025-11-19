<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $sql = "INSERT INTO servicos (nome_servico, valor_hora_base) VALUES (:n, :v)";
        $stmt = $conn->prepare($sql);
        
        // FIXED: Added [ ], removed stray comma, and added ':n'
        $stmt->execute([
            ':n' => $_POST['nome_servico'], // Assuming input is named 'nome_servico'
            ':v' => $_POST['valor_hora']
        ]);
        
        print "<script>location.href='?page=listar-servico';</script>";
        break;

    case 'editar':
        $sql = "UPDATE servicos SET nome_servico=:n, valor_hora_base=:v WHERE id_servico=:id";
        $stmt = $conn->prepare($sql);
        
        // FIXED: Added [ ], removed stray comma, and added ':n'
        $stmt->execute([
            ':n' => $_POST['nome_servico'],
            ':v' => $_POST['valor_hora'], 
            ':id'=> $_POST['id_servico']
        ]);
        
        print "<script>location.href='?page=listar-servico';</script>";
        break;

    case 'excluir':
        // FIXED: Switched to prepared statement for security
        $sql = "DELETE FROM servicos WHERE id_servico = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $_REQUEST['id']]);
        
        print "<script>location.href='?page=listar-servico';</script>";
        break;
}
?>