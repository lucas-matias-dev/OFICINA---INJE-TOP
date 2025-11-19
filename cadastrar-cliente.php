<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0"><i class="fas fa-user-plus"></i> Novo Cliente</h4>
    </div>
    <div class="card-body">
        <form action="?page=salvar-cliente" method="POST">
            <input type="hidden" name="acao" value="cadastrar">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nome Completo *</label>
                    <input type="text" name="nome" class="form-control" required placeholder="Ex: João da Silva">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">CPF / CNPJ *</label>
                    <input type="text" name="cpf_cnpj" class="form-control" required placeholder="Somente números">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" placeholder="cliente@email.com">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telefone / WhatsApp</label>
                    <input type="text" name="telefone" class="form-control" placeholder="(00) 00000-0000">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço Completo</label>
                <textarea name="endereco" class="form-control" rows="2"></textarea>
            </div>
            
            <hr>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="?page=listar-cliente" class="btn btn-secondary me-md-2">Cancelar</a>
                <button type="submit" class="btn btn-success">Salvar Cadastro</button>
            </div>
        </form>
    </div>
</div>