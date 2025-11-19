<div class="row">
    <div class="col-12 mb-4">
        <h2 class="text-secondary"><i class="fas fa-chart-line"></i> Visão Geral da Oficina</h2>
    </div>
</div>

<!-- SEÇÃO 1: CARROSSEL DE PROJETOS EM ANDAMENTO -->
<?php
    // Busca projetos que NÃO estão finalizados e traz a foto do carro vinculado
    $sql_proj = "SELECT p.*, c.modelo, c.foto_carro 
                 FROM projetos p 
                 INNER JOIN carros c ON p.id_carro = c.id_carro 
                 WHERE p.status != 'finalizado' 
                 ORDER BY p.id_projeto DESC LIMIT 5";
    $res_proj = $conn->query($sql_proj);
    $total_proj = $res_proj->rowCount();
?>

<?php if($total_proj > 0): ?>
<div class="card mb-5 shadow-sm">
    <div class="card-header bg-dark text-white">
        <i class="fas fa-tasks"></i> Projetos em Destaque
    </div>
    <div class="card-body p-0">
        <div id="carouselProjetos" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php 
                $active = true; // Variável para marcar o primeiro slide como ativo
                while($proj = $res_proj->fetch()): 
                    // Define imagem: ou a do carro, ou uma genérica cinza
                    $img = (!empty($proj['foto_carro']) && file_exists($proj['foto_carro'])) 
                           ? $proj['foto_carro'] 
                           : 'https://placehold.co/800x300/EEE/31343C?text=Projeto+Sem+Foto';
                ?>
                    <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                        <!-- Imagem com altura fixa e object-fit para não distorcer -->
                        <img src="<?php echo $img; ?>" class="d-block w-100" alt="Carro" style="height: 350px; object-fit: cover; opacity: 0.9;">
                        
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-2">
                            <h5><?php echo $proj['titulo_projeto']; ?></h5>
                            <p>
                                Veículo: <b><?php echo $proj['modelo']; ?></b> | 
                                Status: <span class="badge bg-warning text-dark"><?php echo strtoupper(str_replace('_', ' ', $proj['status'])); ?></span>
                            </p>
                            <a href="?page=editar-projeto&id=<?php echo $proj['id_projeto']; ?>" class="btn btn-sm btn-outline-light">Gerenciar Projeto</a>
                        </div>
                    </div>
                <?php 
                    $active = false; // Desativa para os próximos loops
                endwhile; 
                ?>
            </div>
            <!-- Controles do Carrossel -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProjetos" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselProjetos" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <!-- SEÇÃO 2: ÚLTIMOS CARROS (CARDS) -->
    <div class="col-md-8">
        <h4 class="mb-3"><i class="fas fa-car"></i> Últimos Veículos Cadastrados</h4>
        <div class="row">
            <?php
                $res_car = $conn->query("SELECT * FROM carros ORDER BY id_carro DESC LIMIT 3");
                while($car = $res_car->fetch()):
                    $img_car = (!empty($car['foto_carro']) && file_exists($car['foto_carro'])) 
                               ? $car['foto_carro'] 
                               : 'https://placehold.co/400x300/EEE/31343C?text=Sem+Foto';
            ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo $img_car; ?>" class="card-img-top" alt="Carro" style="height: 150px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $car['modelo']; ?></h5>
                        <p class="card-text text-muted small">
                            <?php echo $car['marca']; ?> - <?php echo $car['placa']; ?><br>
                            <span class="text-primary"><?php echo $car['motorizacao']; ?></span>
                        </p>
                        <a href="?page=editar-carro&id=<?php echo $car['id_carro']; ?>" class="btn btn-primary btn-sm w-100">Ver Detalhes</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- SEÇÃO 3: PEÇAS E ALERTAS (LIST GROUP) -->
    <div class="col-md-4">
        <h4 class="mb-3"><i class="fas fa-exclamation-triangle"></i> Alerta de Estoque</h4>
        <div class="list-group shadow-sm">
            <?php
                // Busca peças com estoque baixo (menos de 5)
                $res_pecas = $conn->query("SELECT * FROM pecas WHERE quantidade_estoque < 5 ORDER BY quantidade_estoque ASC LIMIT 5");
                
                if($res_pecas->rowCount() > 0):
                    while($peca = $res_pecas->fetch()):
            ?>
                <a href="?page=editar-peca&id=<?php echo $peca['id_peca']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold"><?php echo $peca['nome_peca']; ?></div>
                        <small class="text-muted"><?php echo $peca['fabricante']; ?></small>
                    </div>
                    <span class="badge bg-danger rounded-pill"><?php echo $peca['quantidade_estoque']; ?> un</span>
                </a>
            <?php 
                    endwhile;
                else:
            ?>
                <div class="list-group-item text-center text-success">
                    <i class="fas fa-check-circle"></i> Estoque em dia!
                </div>
            <?php endif; ?>
            
            <a href="?page=listar-peca" class="list-group-item list-group-item-action bg-light text-center text-primary small">
                Ver estoque completo
            </a>
        </div>
    </div>
</div>