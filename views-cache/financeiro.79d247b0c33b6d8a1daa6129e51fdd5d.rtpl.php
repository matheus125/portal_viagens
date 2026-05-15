<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6"><h3 class="mb-0">Financeiro</h3></div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-md-3"><div class="card metric-card"><div class="card-body"><span>Receber</span><h3>R$ <?php echo formatPrice($summary["receber"]); ?></h3></div></div></div>
        <div class="col-md-3"><div class="card metric-card"><div class="card-body"><span>Pagar</span><h3>R$ <?php echo formatPrice($summary["pagar"]); ?></h3></div></div></div>
        <div class="col-md-3"><div class="card metric-card"><div class="card-body"><span>Reembolsos</span><h3>R$ <?php echo formatPrice($summary["reembolsos"]); ?></h3></div></div></div>
        <div class="col-md-3"><div class="card metric-card"><div class="card-body"><span>Lucro pago</span><h3>R$ <?php echo formatPrice($summary["lucro"]); ?></h3></div></div></div>
      </div>

      <div class="row g-3 mt-1">
        <div class="col-12 col-xl-4">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Novo lancamento</h3></div>
            <form method="post" action="<?php echo appUrl('/admin/financeiro/create'); ?>">
              <?php echo csrfField(); ?>

              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Tipo</label>
                  <select class="form-select" name="tipo" required>
                    <option>Receber</option>
                    <option>Pagar</option>
                    <option>Reembolso</option>
                    <option>Comissao</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Empresa</label>
                  <select class="form-select" name="empresa_id">
                    <option value="">Sem empresa</option>
                    <?php $counter1=-1;  if( isset($empresas) && ( is_array($empresas) || $empresas instanceof Traversable ) && sizeof($empresas) ) foreach( $empresas as $key1 => $value1 ){ $counter1++; ?>

                    <option value="<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?>"><?php echo htmlspecialchars( $value1["razao_social"], ENT_COMPAT, 'UTF-8', FALSE ); ?></option>
                    <?php } ?>

                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Viagem</label>
                  <select class="form-select" name="viagem_id">
                    <option value="">Sem viagem</option>
                    <?php $counter1=-1;  if( isset($viagens) && ( is_array($viagens) || $viagens instanceof Traversable ) && sizeof($viagens) ) foreach( $viagens as $key1 => $value1 ){ $counter1++; ?>

                    <option value="<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?>">#<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?> - <?php echo htmlspecialchars( $value1["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?> / <?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></option>
                    <?php } ?>

                  </select>
                </div>
                <div class="mb-3"><label class="form-label">Centro de custo</label><input class="form-control" name="centro_custo"></div>
                <div class="mb-3"><label class="form-label">Descricao</label><input class="form-control" name="descricao" required></div>
                <div class="mb-3"><label class="form-label">Valor</label><input class="form-control" name="valor_total" required placeholder="0,00"></div>
                <div class="mb-3"><label class="form-label">Vencimento</label><input class="form-control" type="date" name="data_vencimento"></div>
                <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-select" name="status">
                    <option>Aberto</option>
                    <option>Pago</option>
                    <option>Vencido</option>
                  </select>
                </div>
              </div>
              <div class="card-footer text-end"><button class="btn btn-primary">Salvar</button></div>
            </form>
          </div>
        </div>

        <div class="col-12 col-xl-8">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Lancamentos</h3></div>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead><tr><th>#</th><th>Tipo</th><th>Empresa</th><th>Descricao</th><th>Vencimento</th><th>Status</th><th>Total</th><th class="text-end">Acoes</th></tr></thead>
                <tbody>
                  <?php $counter1=-1;  if( isset($lancamentos) && ( is_array($lancamentos) || $lancamentos instanceof Traversable ) && sizeof($lancamentos) ) foreach( $lancamentos as $key1 => $value1 ){ $counter1++; ?>

                  <tr>
                    <td><?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["tipo"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["empresa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["descricao"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["data_vencimento"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></span></td>
                    <td>R$ <?php echo formatPrice($value1["valor_total"]); ?></td>
                    <td class="text-end">
                      <form method="post" action="<?php echo appUrl('/admin/financeiro/' . $value1["id"] . '/pagar'); ?>" class="d-inline"><?php echo csrfField(); ?><button class="btn btn-sm btn-outline-success"><i class="bi bi-check2"></i></button></form>
                      <form method="post" action="<?php echo appUrl('/admin/financeiro/' . $value1["id"] . '/cancelar'); ?>" class="d-inline" onsubmit="return confirm('Cancelar lancamento?')"><?php echo csrfField(); ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button></form>
                    </td>
                  </tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
