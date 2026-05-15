<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard Executivo</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
        <li class="breadcrumb-item"><a href="<?php echo appUrl('/admin/index/'); ?>">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card metric-card">
            <div class="card-body">
              <span class="text-secondary">Total de viagens</span>
              <h2 class="mt-2 mb-0"><?php echo htmlspecialchars( $total_viagens, ENT_COMPAT, 'UTF-8', FALSE ); ?></h2>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card metric-card">
            <div class="card-body">
              <span class="text-secondary">Passageiros</span>
              <h2 class="mt-2 mb-0"><?php echo htmlspecialchars( $total_passageiros, ENT_COMPAT, 'UTF-8', FALSE ); ?></h2>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card metric-card">
            <div class="card-body">
              <span class="text-secondary">Pendentes</span>
              <h2 class="mt-2 mb-0"><?php echo htmlspecialchars( $viagens_pendentes, ENT_COMPAT, 'UTF-8', FALSE ); ?></h2>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card metric-card">
            <div class="card-body">
              <span class="text-secondary">Financeiro</span>
              <h2 class="mt-2 mb-0">R$ <?php echo formatPrice($total_financeiro); ?></h2>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mt-1">
        <div class="col-12 col-xl-8">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Operacao</h3>
            </div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-4">
                  <span class="text-secondary">Emitidas hoje</span>
                  <h4><?php echo htmlspecialchars( $viagens_emitidas_hoje, ENT_COMPAT, 'UTF-8', FALSE ); ?></h4>
                </div>
                <div class="col-md-4">
                  <span class="text-secondary">Empresas ativas</span>
                  <h4><?php echo htmlspecialchars( $empresas_ativas, ENT_COMPAT, 'UTF-8', FALSE ); ?></h4>
                </div>
                <div class="col-md-4">
                  <span class="text-secondary">Cancelamentos</span>
                  <h4><?php echo htmlspecialchars( $cancelamentos, ENT_COMPAT, 'UTF-8', FALSE ); ?></h4>
                </div>
              </div>
              <div id="sales-chart" class="mt-4"></div>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-4">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Alertas</h3>
            </div>
            <div class="card-body p-0">
              <table class="table table-sm mb-0">
                <tbody>
                  <?php $counter1=-1;  if( isset($alertas) && ( is_array($alertas) || $alertas instanceof Traversable ) && sizeof($alertas) ) foreach( $alertas as $key1 => $value1 ){ $counter1++; ?>

                  <tr>
                    <td><?php echo htmlspecialchars( $value1["tipo"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["titulo"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["data_referencia"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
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

<script>
  window.dashboardCharts = {
    viagensPorMes: <?php echo jsonEncode($viagens_por_mes); ?>,
    gastosMensais: <?php echo jsonEncode($gastos_mensais); ?>,
    statusViagens: <?php echo jsonEncode($status_viagens); ?>

  };
</script>
