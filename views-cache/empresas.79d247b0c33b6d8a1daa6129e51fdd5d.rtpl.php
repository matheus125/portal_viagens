<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Empresas e Orgaos</h3>
      <a href="<?php echo appUrl('/admin/empresas/create'); ?>" class="btn btn-primary">Nova empresa</a>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Empresa</th>
                <th>Contrato</th>
                <th>Consultor</th>
                <th>Contato</th>
                <th>Local</th>
                <th class="text-end">Acoes</th>
              </tr>
            </thead>
            <tbody>
              <?php $counter1=-1;  if( isset($empresas) && ( is_array($empresas) || $empresas instanceof Traversable ) && sizeof($empresas) ) foreach( $empresas as $key1 => $value1 ){ $counter1++; ?>

              <tr>
                <td><?php echo htmlspecialchars( $value1["informacoes_gerais"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["informacoes_os"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["consultor"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["telefone"], ENT_COMPAT, 'UTF-8', FALSE ); ?> / <?php echo htmlspecialchars( $value1["email"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td><?php echo htmlspecialchars( $value1["local_servico"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                <td class="text-end">
                  <a href="<?php echo appUrl('/admin/empresas/' . $value1["id"]); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                  <a href="<?php echo appUrl('/admin/empresas/' . $value1["id"] . '/delete'); ?>" onclick="return confirm('Deseja realmente excluir esta empresa?')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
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
