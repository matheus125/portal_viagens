<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid"><h3 class="mb-0">Configuracoes</h3></div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <form method="post" action="<?php echo appUrl('/admin/configuracoes'); ?>">
        <?php echo csrfField(); ?>

        <div class="row g-3">
          <div class="col-12 col-xl-6">
            <div class="card">
              <div class="card-header"><h3 class="card-title">Empresa e PDF</h3></div>
              <div class="card-body">
                <div class="mb-3"><label class="form-label">Nome do sistema</label><input class="form-control" name="sistema.nome" value="<?php echo htmlspecialchars( $config['sistema["nome"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">Razao social</label><input class="form-control" name="empresa.razao_social" value="<?php echo htmlspecialchars( $config['empresa["razao_social"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">CNPJ</label><input class="form-control" name="empresa.cnpj" value="<?php echo htmlspecialchars( $config['empresa["cnpj"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">Assinatura do PDF</label><input class="form-control" name="pdf.assinatura" value="<?php echo htmlspecialchars( $config['pdf["assinatura"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">Logo</label><input class="form-control" name="empresa.logo" value="<?php echo htmlspecialchars( $config['empresa["logo"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
              </div>
            </div>
          </div>

          <div class="col-12 col-xl-6">
            <div class="card">
              <div class="card-header"><h3 class="card-title">SMTP e integracoes</h3></div>
              <div class="card-body">
                <div class="mb-3"><label class="form-label">SMTP host</label><input class="form-control" name="smtp.host" value="<?php echo htmlspecialchars( $config['smtp["host"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">SMTP usuario</label><input class="form-control" name="smtp.usuario" value="<?php echo htmlspecialchars( $config['smtp["usuario"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">WhatsApp token</label><input class="form-control" name="whatsapp.token" value="<?php echo htmlspecialchars( $config['whatsapp["token"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">API aerea</label><input class="form-control" name="integracao.aerea" value="<?php echo htmlspecialchars( $config['integracao["aerea"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">Token da API REST</label><input class="form-control" name="api.token" value="<?php echo htmlspecialchars( $config['api["token"]'] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>"></div>
                <div class="mb-3"><label class="form-label">Tema</label>
                  <select class="form-select" name="tema.modo">
                    <option value="claro">Claro</option>
                    <option value="escuro">Escuro</option>
                  </select>
                </div>
              </div>
              <div class="card-footer text-end"><button class="btn btn-primary">Salvar configuracoes</button></div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>
