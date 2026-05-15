<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">Usuarios</h3>
    <a href="<?php echo appUrl('/admin/usuarios/create'); ?>" class="btn btn-sm btn-primary">Novo cadastro</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Login</th>
            <th>Perfil</th>
            <th>Status</th>
            <th class="text-end">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <?php $counter1=-1;  if( isset($users) && ( is_array($users) || $users instanceof Traversable ) && sizeof($users) ) foreach( $users as $key1 => $value1 ){ $counter1++; ?>

          <tr>
            <td><?php echo htmlspecialchars( $value1["iduser"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
            <td><?php echo htmlspecialchars( $value1["person"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
            <td><?php echo htmlspecialchars( $value1["email"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
            <td><?php echo htmlspecialchars( $value1["login"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
            <td><?php echo htmlspecialchars( $value1["tipo_usuario"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
            <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></span></td>
            <td class="text-end">
              <a href="<?php echo appUrl('/admin/usuarios/' . $value1["iduser"]); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
              <a href="<?php echo appUrl('/admin/usuarios/' . $value1["iduser"] . '/password'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-key"></i></a>
              <a href="<?php echo appUrl('/admin/usuarios/' . $value1["iduser"] . '/delete'); ?>" onclick="return confirm('Deseja realmente excluir este registro?')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>
</div>
