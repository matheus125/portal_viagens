<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card mb-4">
  <div class="card-header d-flex justify-content-center">
    <h3 class="card-title mb-0">ORÇAMENTOS</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body p-0">
    <table class="table">
      <thead>
        <tr>
          <th style="width: 10px">#</th>
          <th>Nome</th>
          <th style="width: 300px">&nbsp; Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if( $orcamentos ){ ?>
        <?php $counter1=-1;  if( isset($orcamentos) && ( is_array($orcamentos) || $orcamentos instanceof Traversable ) && sizeof($orcamentos) ) foreach( $orcamentos as $key1 => $value1 ){ $counter1++; ?>
        <tr>
          <td><?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["localizador"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["data_emissao"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["duracao"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["escalas"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["bagagem"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["classe"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["tarifa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["taxa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["tx_embarque"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["total"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td>
            <a href="<?php echo appUrl('/admin/orcamentos/' . $value1["id"]); ?>" class="btn btn-primary btn-xs">
              <i class="fa fa-edit"></i> Editar
            </a>
            <a href="<?php echo appUrl('/admin/orcamentos/' . $value1["id"] . '/delete'); ?>"
              onclick="return confirm('Deseja realmente excluir este registro?')" class="btn btn-danger btn-xs">
              <i class="fa fa-trash"></i> Excluir
            </a>
          </td>
        </tr>
        <?php } ?>
        <?php }else{ ?>
        <tr>
          <td colspan="15">Nenhum orçamento encontrado.</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <!-- /.card-body -->
  <div class="card-footer clearfix">
    <a href="<?php echo appUrl('/admin/orcamentos/create'); ?>" class="btn btn-sm btn-primary float-start">
      NOVO CADASTRO
    </a>
  </div>
</div>
