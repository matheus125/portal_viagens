<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h3 class="mb-0">Gestao de Viagens</h3>
        </div>
        <div class="col-sm-6 text-sm-end">
          <a href="<?php echo appUrl('/admin/viagens/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova solicitacao
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Fluxo operacional</h3>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Empresa</th>
                <th>Trecho</th>
                <th>Ida</th>
                <th>Passageiros</th>
                <th>Status</th>
                <th>Total</th>
                <th class="text-end">Acoes</th>
              </tr>
            </thead>
            <tbody>
              <?php $counter1=-1;  if( isset($viagens) && ( is_array($viagens) || $viagens instanceof Traversable ) && sizeof($viagens) ) foreach( $viagens as $key1 => $value1 ){ $counter1++; ?>

              <tr>
                <td><?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td>
                  <strong><?php echo htmlspecialchars( $value1["empresa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></strong><br>
                  <small class="text-secondary"><?php echo htmlspecialchars( $value1["orgao"], ENT_COMPAT, 'UTF-8', FALSE ); ?></small>
                </td>
                <td><?php echo htmlspecialchars( $value1["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?> &rarr; <?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["data_ida"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["total_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><span class="badge text-bg-primary"><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></span></td>
                <td>R$ <?php echo formatPrice($value1["valor_total"]); ?></td>
                <td class="text-end">
                  <a href="<?php echo appUrl('/admin/viagens/' . $value1["id"]); ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="<?php echo appUrl('/admin/viagens/' . $value1["id"] . '/pdf'); ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="bi bi-filetype-pdf"></i>
                  </a>
                </td>
              </tr>
              <?php } ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
