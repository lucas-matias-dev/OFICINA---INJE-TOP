<?php
// Ativa exibição de erros para debug
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

switch ($_REQUEST['acao']) {
    case 'cadastrar':
        try {
            // --- 1. Lógica de Upload ---
            $caminho_foto = null; 

            // Verifica se enviou arquivo e se não tem erro de upload (código 0)
            if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
                $pasta = "uploads/";
                
                // CRIA A PASTA SE NÃO EXISTIR (Resolve o erro "No such file")
                if(!is_dir($pasta)){
                    mkdir($pasta, 0777, true);
                }

                $nome_arquivo = $_FILES['foto']['name'];
                $extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
                
                // Gera nome único (Ex: 5f3a... .jpg)
                $novo_nome = md5(time() . rand(0, 9999)) . "." . $extensao;
                $destino = $pasta . $novo_nome;

                // Tenta mover o arquivo para a pasta
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $destino)){
                    $caminho_foto = $destino; // Salva "uploads/arquivo.jpg"
                }
            }
            // --- Fim Upload ---

            // --- 2. Inserção no Banco ---
            // ATENÇÃO: Coluna 'foto_carro' (singular)
            $sql = "INSERT INTO carros (id_cliente, marca, modelo, ano_modelo, placa, motorizacao, foto_carro) 
                    VALUES (:idc, :mar, :mod, :ano, :pla, :mot, :foto)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':idc' => $_POST['id_cliente'],
                ':mar' => $_POST['marca'],
                ':mod' => $_POST['modelo'],
                ':ano' => $_POST['ano_modelo'],
                ':pla' => $_POST['placa'],
                ':mot' => $_POST['motorizacao'],
                ':foto'=> $caminho_foto
            ]);

            print "<script>alert('Veículo cadastrado com sucesso!'); location.href='?page=listar-carro';</script>";
            
        } catch(PDOException $e) {
            print "<div class='alert alert-danger'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
        }
        break;
        
    case 'editar':
        try {
            // Edição mantém a lógica anterior (sem foto por enquanto)
            $sql = "UPDATE carros SET marca=:mar, modelo=:mod, ano_modelo=:ano, placa=:pla, motorizacao=:mot WHERE id_carro=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':mar' => $_POST['marca'],
                ':mod' => $_POST['modelo'],
                ':ano' => $_POST['ano_modelo'],
                ':pla' => $_POST['placa'],
                ':mot' => $_POST['motorizacao'],
                ':id'  => $_POST['id_carro']
            ]);
            print "<script>alert('Veículo atualizado!'); location.href='?page=listar-carro';</script>";
        } catch(PDOException $e) { print "<div class='alert alert-danger'>Erro: " . $e->getMessage() . "</div>"; }
        break;

    case 'excluir':
        try {
             $sql = "DELETE FROM carros WHERE id_carro = :id";
             $stmt = $conn->prepare($sql);
             $stmt->execute([':id' => $_REQUEST['id']]);
             print "<script>alert('Veículo excluído!'); location.href='?page=listar-carro';</script>";
        } catch(PDOException $e) {
             if ($e->getCode() == '23000') {
                print "<script>alert('OPERAÇÃO NEGADA! Existem projetos vinculados.'); location.href='?page=listar-carro';</script>";
             } else {
                print "<div class='alert alert-danger'>Erro: " . $e->getMessage() . "</div>";
             }
        }
        break;
}
?>