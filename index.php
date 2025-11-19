<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TurboManager - Oficina de Preparação</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .navbar-brand i { margin-right: 8px; }
        
        /* --- CORREÇÃO DO RODAPÉ (STICKY FOOTER) --- */
        body { 
            background-color: #f8f9fa;
            /* Transforma o corpo em uma coluna flexível */
            display: flex;
            flex-direction: column;
            /* Força a altura mínima ser 100% da janela */
            min-height: 100vh;
        }
        
        /* Essa classe faz o conteúdo principal crescer e empurrar o rodapé */
        .main-content {
            flex: 1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-tachometer-alt"></i> TurboManager</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=listar-cliente">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=listar-carro">Carros</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=listar-peca">Peças</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=listar-servico">Serviços</a></li>
                    <li class="nav-item"><a class="nav-link active" href="?page=listar-projeto">Projetos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Adicionei a classe 'main-content' aqui -->
    <div class="container main-content">
        <?php
            // Conexão com o banco (Certifique-se que config.php existe)
            include("config.php");
            
            // Pega a página da URL, se não tiver, assume 'home'
            $page = isset($_REQUEST['page']) ? $_REQUEST['page'] : 'home';

            switch ($page) {
                // CLIENTES
                case 'cadastrar-cliente': include("cadastrar-cliente.php"); break;
                case 'listar-cliente':    include("listar-cliente.php"); break;
                case 'editar-cliente':    include("editar-cliente.php"); break;
                case 'salvar-cliente':    include("salvar-cliente.php"); break;

                // CARROS
                case 'cadastrar-carro': include("cadastrar-carro.php"); break;
                case 'listar-carro':    include("listar-carro.php"); break;
                case 'editar-carro':    include("editar-carro.php"); break;
                case 'salvar-carro':    include("salvar-carro.php"); break;

                // PEÇAS
                case 'cadastrar-peca': include("cadastrar-peca.php"); break;
                case 'listar-peca':    include("listar-peca.php"); break;
                case 'editar-peca':    include("editar-peca.php"); break;
                case 'salvar-peca':    include("salvar-peca.php"); break;

                // SERVIÇOS
                case 'cadastrar-servico': include("cadastrar-servico.php"); break;
                case 'listar-servico':    include("listar-servico.php"); break;
                case 'editar-servico':    include("editar-servico.php"); break;
                case 'salvar-servico':    include("salvar-servico.php"); break;

                // PROJETOS
                case 'cadastrar-projeto': include("cadastrar-projeto.php"); break;
                case 'listar-projeto':    include("listar-projeto.php"); break;
                case 'editar-projeto':    include("editar-projeto.php"); break;
                case 'salvar-projeto':    include("salvar-projeto.php"); break;

                // DASHBOARD
                default:
                    include("home.php");
            }
        ?>
    </div>
    
    <!-- Rodapé -->
    <div class="container-fluid bg-dark text-white text-center p-3 mt-5">
        <small>TurboManager v1.0 &copy; <?php echo date('Y'); ?></small>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>