<?php
// ARQUIVO: salvar-cliente.php
// Descrição: Controlador que processa as requisições do formulário de clientes.

// Verifica se a ação foi definida
$acao = isset($_REQUEST['acao'])? $_REQUEST['acao'] : '';

switch ($acao) {
    case 'cadastrar':
        // 1. Recebimento e Sanitização de Dados
        $nome     = trim($_POST['nome']);
        $cpf      = trim($_POST['cpf_cnpj']);
        $email    = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $telefone = $_POST['telefone'];
        $endereco = $_POST['endereco'];

        // 2. Validação Básica (Backend)
        if(empty($nome) | empty($cpf)) {
            print "<script>alert('Campos Nome e CPF são obrigatórios!'); history.back();</script>";
            exit;
        }

        // 3. Preparação da Query (INSERT)
        $sql = "INSERT INTO clientes (nome, cpf_cnpj, email, telefone, endereco) 
                VALUES (:nome, :cpf, :email, :tel, :end)";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':cpf', $cpf);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':tel', $telefone);
            $stmt->bindValue(':end', $endereco);
            
            if($stmt->execute()) {
                print "<script>alert('Cliente cadastrado com sucesso!'); location.href='?page=listar-cliente';</script>";
            }
        } catch (PDOException $e) {
            // Tratamento de Duplicidade de CPF (Erro 23000)
            if ($e->getCode() == 23000) {
                print "<script>alert('Erro: Este CPF/CNPJ já está cadastrado no sistema.'); history.back();</script>";
            } else {
                print "<script>alert('Erro ao cadastrar: ". $e->getMessage(). "'); history.back();</script>";
            }
        }
        break;

    case 'editar':
        // Lógica similar ao cadastrar, mas com UPDATE e WHERE id
        $id = $_POST['id_cliente'];
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf_cnpj'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $endereco = $_POST['endereco'];

        $sql = "UPDATE clientes SET nome=:nome, cpf_cnpj=:cpf, email=:email, telefone=:tel, endereco=:end 
                WHERE id_cliente=:id";
        
        $stmt = $conn->prepare($sql);
        
        if($stmt->execute([
            ':nome' => $nome, ':cpf' => $cpf, ':email' => $email, 
            ':tel' => $telefone, ':end' => $endereco, ':id' => $id
        ])) {
            print "<script>alert('Dados do cliente atualizados!'); location.href='?page=listar-cliente';</script>";
        }
        break;

    case 'excluir':
        $id = $_REQUEST['id_cliente'];
        
        $sql = "DELETE FROM clientes WHERE id_cliente = :id";
        $stmt = $conn->prepare($sql);
        
        try {
            $stmt->execute([':id' => $id]);
            print "<script>alert('Cliente excluído com sucesso!'); location.href='?page=listar-cliente';</script>";
        } catch (PDOException $e) {
            // Captura violação de Foreign Key (Cliente tem Carros/Projetos)
            print "<script>
                alert('Não é possível excluir este cliente pois existem Carros ou Projetos associados a ele. Remova as dependências primeiro.'); 
                location.href='?page=listar-cliente';
            </script>";
        }
        break;
}
?>