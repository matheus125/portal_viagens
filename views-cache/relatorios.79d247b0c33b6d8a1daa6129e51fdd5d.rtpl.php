<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3 class="mb-0">Relatorios</h3>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-3">
        <div class="card-body d-flex flex-wrap gap-2">
          <a class="btn btn-outline-primary" href="<?php echo appUrl('/admin/relatorios/viagens/pdf'); ?>" target="_blank">Viagens PDF</a>
          <a class="btn btn-outline-primary" href="<?php echo appUrl('/admin/relatorios/viagens/csv'); ?>">Viagens CSV</a>
          <a class="btn btn-outline-success" href="<?php echo appUrl('/admin/relatorios/financeiro/pdf'); ?>" target="_blank">Financeiro PDF</a>
          <a class="btn btn-outline-success" href="<?php echo appUrl('/admin/relatorios/financeiro/excel'); ?>">Financeiro Excel</a>
          <a class="btn btn-outline-secondary" href="<?php echo appUrl('/admin/relatorios/destinos/csv'); ?>">Destinos CSV</a>
          <a class="btn btn-outline-danger" href="<?php echo appUrl('/admin/relatorios/cancelamentos/pdf'); ?>" target="_blank">Cancelamentos PDF</a>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-xl-7">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Viagens realizadas</h3></div>
            <div class="table-responsive">
              <table class="table table-sm table-hover mb-0">
                <thead><tr><th>#</th><th>Empresa</th><th>Trecho</th><th>Data</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                  <?php $counter1=-1;  if( isset($viagens) && ( is_array($viagens) || $viagens instanceof Traversable ) && sizeof($viagens) ) foreach( $viagens as $key1 => $value1 ){ $counter1++; ?>

                  <tr><td><?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["empresa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?> / <?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["data_ida"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td>R$ <?php echo formatPrice($value1["valor_total"]); ?></td></tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-5">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Financeiro por empresa</h3></div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead><tr><th>Empresa</th><th>Tipo</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                  <?php $counter1=-1;  if( isset($financeiro_empresa) && ( is_array($financeiro_empresa) || $financeiro_empresa instanceof Traversable ) && sizeof($financeiro_empresa) ) foreach( $financeiro_empresa as $key1 => $value1 ){ $counter1++; ?>

                  <tr><td><?php echo htmlspecialchars( $value1["empresa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["tipo"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td>R$ <?php echo formatPrice($value1["total"]); ?></td></tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>

          <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Destinos mais usados</h3></div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead><tr><th>Destino</th><th>Viagens</th><th>Total</th></tr></thead>
                <tbody>
                  <?php $counter1=-1;  if( isset($destinos) && ( is_array($destinos) || $destinos instanceof Traversable ) && sizeof($destinos) ) foreach( $destinos as $key1 => $value1 ){ $counter1++; ?>

                  <tr><td><?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td><?php echo htmlspecialchars( $value1["viagens"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td><td>R$ <?php echo formatPrice($value1["total"]); ?></td></tr>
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
