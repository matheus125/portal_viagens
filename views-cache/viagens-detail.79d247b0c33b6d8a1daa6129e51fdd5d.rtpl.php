<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h3 class="mb-0">Viagem #<?php echo htmlspecialchars( $viagem["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h3>
        </div>
        <div class="col-sm-6 text-sm-end">
        <a href="<?php echo appUrl('/admin/viagens'); ?>" class="btn btn-outline-secondary">Voltar</a>
        <a href="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/pdf'); ?>" target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-filetype-pdf"></i> PDF
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-12 col-xl-8">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">Resumo operacional</h3>
              <span class="badge text-bg-primary"><?php echo htmlspecialchars( $viagem["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></span>
            </div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <span class="text-secondary">Empresa</span>
                  <h5><?php echo htmlspecialchars( $viagem["empresa"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-6">
                  <span class="text-secondary">Orgao / contrato</span>
                  <h5><?php echo htmlspecialchars( $viagem["orgao"], ENT_COMPAT, 'UTF-8', FALSE ); ?> <?php echo htmlspecialchars( $viagem["contrato"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-6">
                  <span class="text-secondary">Origem</span>
                  <h5><?php echo htmlspecialchars( $viagem["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-6">
                  <span class="text-secondary">Destino</span>
                  <h5><?php echo htmlspecialchars( $viagem["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-6">
                  <span class="text-secondary">Ida</span>
                  <h5><?php echo htmlspecialchars( $viagem["data_ida"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-6">
                  <span class="text-secondary">Volta</span>
                  <h5><?php echo htmlspecialchars( $viagem["data_volta"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-4">
                  <span class="text-secondary">Companhia</span>
                  <h5><?php echo htmlspecialchars( $viagem["companhia"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-4">
                  <span class="text-secondary">Classe</span>
                  <h5><?php echo htmlspecialchars( $viagem["classe"], ENT_COMPAT, 'UTF-8', FALSE ); ?></h5>
                </div>
                <div class="col-md-4">
                  <span class="text-secondary">Total</span>
                  <h5>R$ <?php echo formatPrice($viagem["valor_total"]); ?></h5>
                </div>
              </div>
            </div>
            <div class="card-footer d-flex flex-wrap gap-2">
              <form method="post" action="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/analisar'); ?>"><?php echo csrfField(); ?><button class="btn btn-outline-primary">Enviar para analise</button></form>
              <form method="post" action="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/aprovar'); ?>"><?php echo csrfField(); ?><button class="btn btn-success">Aprovar</button></form>
              <form method="post" action="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/financeiro'); ?>"><?php echo csrfField(); ?><button class="btn btn-outline-success">Validar financeiro</button></form>
              <form method="post" action="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/emitir'); ?>"><?php echo csrfField(); ?><button class="btn btn-primary">Emitir passagem</button></form>
              <form method="post" action="<?php echo appUrl('/admin/viagens/' . $viagem["id"] . '/cancelar'); ?>" onsubmit="return confirm('Cancelar esta viagem?')"><?php echo csrfField(); ?><button class="btn btn-outline-danger">Cancelar</button></form>
            </div>
          </div>

          <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Passageiros vinculados</h3></div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <thead><tr><th>Nome</th><th>E-mail</th><th>Assento</th><th>Ticket</th><th>Valor</th></tr></thead>
                <tbody>
                  <?php $counter1=-1;  if( isset($passageiros) && ( is_array($passageiros) || $passageiros instanceof Traversable ) && sizeof($passageiros) ) foreach( $passageiros as $key1 => $value1 ){ $counter1++; ?>

                  <tr>
                    <td><?php echo htmlspecialchars( $value1["nome_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["email"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["assento"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["ticket"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td>R$ <?php echo formatPrice($value1["valor"]); ?></td>
                  </tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-4">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Timeline</h3></div>
            <div class="card-body">
              <ol class="mb-0">
                <li>Solicitacao criada</li>
                <li>Em analise</li>
                <li>Aprovacao do supervisor</li>
                <li>Validacao financeira</li>
                <li>Emissao e comprovante</li>
              </ol>
            </div>
          </div>

          <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Financeiro</h3></div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <tbody>
                  <?php $counter1=-1;  if( isset($financeiro) && ( is_array($financeiro) || $financeiro instanceof Traversable ) && sizeof($financeiro) ) foreach( $financeiro as $key1 => $value1 ){ $counter1++; ?>

                  <tr>
                    <td><?php echo htmlspecialchars( $value1["tipo"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["status"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td>R$ <?php echo formatPrice($value1["valor_total"]); ?></td>
                  </tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          </div>

          <div class="card mt-3">
            <div class="card-header"><h3 class="card-title">Emissao</h3></div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <tbody>
                  <?php $counter1=-1;  if( isset($emissoes) && ( is_array($emissoes) || $emissoes instanceof Traversable ) && sizeof($emissoes) ) foreach( $emissoes as $key1 => $value1 ){ $counter1++; ?>

                  <tr>
                    <td><?php echo htmlspecialchars( $value1["localizador"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
                    <td><?php echo htmlspecialchars( $value1["ticket"], ENT_COMPAT, 'UTF-8', FALSE ); ?></td>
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
