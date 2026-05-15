<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card card-info card-outline mb-4">
  <div class="card-header">
    <h3 class="card-title">Novo Passageiro</h3>
  </div>

  <form class="needs-validation" method="post" action="<?php echo appUrl('/admin/passageiros/create'); ?>" novalidate>
    <?php echo csrfField(); ?>

    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="nome_passageiros" class="form-label">Nome completo</label>
          <input type="text" id="nome_passageiros" name="nome_passageiros" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label for="cpf" class="form-label">CPF</label>
          <input type="text" id="cpf" name="cpf" class="form-control">
        </div>
        <div class="col-md-3">
          <label for="rg" class="form-label">RG</label>
          <input type="text" id="rg" name="rg" class="form-control">
        </div>
        <div class="col-md-3">
          <label for="data_nascimento" class="form-label">Data nascimento</label>
          <input type="date" id="data_nascimento" name="data_nascimento" class="form-control">
        </div>
        <div class="col-md-3">
          <label for="sexo" class="form-label">Sexo</label>
          <select id="sexo" name="sexo" class="form-select">
            <option value="">Selecionar</option>
            <option>Feminino</option>
            <option>Masculino</option>
            <option>Outro</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="telefone" class="form-label">Telefone</label>
          <input type="tel" id="telefone" name="telefone" class="form-control">
        </div>
        <div class="col-md-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label for="empresa_id" class="form-label">Empresa</label>
          <select id="empresa_id" name="empresa_id" class="form-select">
            <option value="">Sem empresa</option>
            <?php $counter1=-1;  if( isset($empresas) && ( is_array($empresas) || $empresas instanceof Traversable ) && sizeof($empresas) ) foreach( $empresas as $key1 => $value1 ){ $counter1++; ?>

            <option value="<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?>"><?php echo htmlspecialchars( $value1["razao_social"], ENT_COMPAT, 'UTF-8', FALSE ); ?></option>
            <?php } ?>

          </select>
        </div>
        <div class="col-md-3">
          <label for="cargo" class="form-label">Cargo</label>
          <input type="text" id="cargo" name="cargo" class="form-control">
        </div>
        <div class="col-md-3">
          <label for="status" class="form-label">Status</label>
          <select id="status" name="status" class="form-select">
            <option>Ativo</option>
            <option>Inativo</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
      <a href="<?php echo appUrl('/admin/passageiros'); ?>" class="btn btn-outline-secondary">Voltar</a>
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </form>
</div>
