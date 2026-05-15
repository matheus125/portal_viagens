<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card mb-4">
  <div class="card-header d-flex justify-content-center">
    <h3 class="card-title mb-0">PASSAGEIROS</h3>
   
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
        <?php $counter1=-1;  if( isset($passageiros) && ( is_array($passageiros) || $passageiros instanceof Traversable ) && sizeof($passageiros) ) foreach( $passageiros as $key1 => $value1 ){ $counter1++; ?>
        <tr>
          <td><?php echo htmlspecialchars( $value1["id_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td><?php echo htmlspecialchars( $value1["nome_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
          <td>
            <a href="<?php echo appUrl('/admin/passageiros/' . $value1["id_passageiros"]); ?>" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i>
              Editar</a>
            <a href="<?php echo appUrl('/admin/passageiros/' . $value1["id_passageiros"] . '/delete'); ?>"
              onclick="return confirm('Deseja realmente excluir este registro?')" class="btn btn-danger btn-xs"><i
                class="fa fa-trash"></i> Excluir</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <!-- /.card-body -->
  <div class="card-footer clearfix">
    <a href="<?php echo appUrl('/admin/passageiros/create'); ?>" class="btn btn-sm btn-primary float-start">
      NOVO CADASTRO
    </a>

  </div>
</div>
