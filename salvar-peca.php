<?php
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

switch ($_REQUEST['acao']) {
    case 'cadastrar':
        try {
            // --- 1. Lógica de Upload ---
            $caminho_foto = null;

            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
                $pasta = "uploads/";
                
                // Cria a pasta se não existir
                if(!is_dir($pasta)){
                    mkdir($pasta, 0777, true);
                }

                $nome_arquivo = $_FILES['foto']['name'];
                $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
                $novo_nome = md5(time() . rand(0, 9999)) . "." . $extensao;
                $destino = $pasta . $novo_nome;

                if(move_uploaded_file($_FILES['foto']['tmp_name'], $destino)){
                    $caminho_foto = $destino;
                }
            }

            // --- 2. Inserção no Banco ---
            $sql = "INSERT INTO pecas (nome_peca, fabricante, quantidade_estoque, preco_venda, foto_peca) 
                    VALUES (:n, :f, :q, :p, :foto)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':n' => $_POST['nome_peca'],
                ':f' => $_POST['fabricante'], 
                ':q' => $_POST['qtd'], 
                ':p' => $_POST['preco'],
                ':foto' => $caminho_foto // Salva o caminho ou NULL
            ]);
            
            print "<script>alert('Peça cadastrada com sucesso!'); location.href='?page=listar-peca';</script>";

        } catch(PDOException $e) {
            print "<div class='alert alert-danger'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
        }
        break;

    case 'editar':
        try {
            $sql = "UPDATE pecas SET nome_peca=:n, fabricante=:f, quantidade_estoque=:q, preco_venda=:p WHERE id_peca=:id";
            $stmt = $conn->prepare($sql);
            
            $stmt->execute([
                ':n' => $_POST['nome_peca'],
                ':f' => $_POST['fabricante'],
                ':q' => $_POST['qtd'],
                ':p' => $_POST['preco'],
                ':id' => $_POST['id_peca']
            ]);
            
            print "<script>alert('Peça atualizada com sucesso!'); location.href='?page=listar-peca';</script>";
        } catch(PDOException $e) {
            print "<div class='alert alert-danger'>Erro ao editar: " . $e->getMessage() . "</div>";
        }
        break;

    case 'excluir':
        try {
            $sql = "DELETE FROM pecas WHERE id_peca = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $_REQUEST['id']]);
            
            print "<script>alert('Peça excluída com sucesso!'); location.href='?page=listar-peca';</script>";
        } catch(PDOException $e) {
            print "<div class='alert alert-danger'>Erro ao excluir: " . $e->getMessage() . "</div>";
        }
        break;
}
?>