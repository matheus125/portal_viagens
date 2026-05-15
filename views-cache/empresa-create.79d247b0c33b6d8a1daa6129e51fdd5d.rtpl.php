<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card card-info card-outline mb-4">
  <div class="card-header">
    <div class="card-title">Contatos Empresa</div>
  </div>

  <form class="needs-validation" action="<?php if( $empresa["id"] ){ ?><?php echo appUrl('/admin/empresas/' . $empresa["id"]); ?><?php }else{ ?><?php echo appUrl('/admin/empresa/create'); ?><?php } ?>" method="post" novalidate>
    <?php echo csrfField(); ?>

    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-4">
          <label for="empresa" class="form-label">Empresa</label>
          <input type="text" class="form-control" id="empresa" name="empresa" value="<?php echo htmlspecialchars( $empresa["razao_social"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" required />
          <div class="invalid-feedback">Informe o nome da empresa.</div>
        </div>

        <div class="col-md-2">
          <label for="codigo_empresa" class="form-label">Código Empresa</label>
          <input type="text" class="form-control" id="codigo_empresa" name="codigo_empresa" value="<?php echo htmlspecialchars( $empresa["codigo_empresa"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" maxlength="30" />
          <div class="invalid-feedback">Informe o código da empresa.</div>
        </div>

        <div class="col-md-4">
          <label for="orgao" class="form-label">Órgão</label>
          <input type="text" class="form-control" id="orgao" name="orgao" value="<?php echo htmlspecialchars( $empresa["orgao"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" />
          <div class="invalid-feedback">Informe o órgão responsável.</div>
        </div>

        <div class="col-md-3">
          <label for="contrato" class="form-label">Contrato</label>
          <input type="text" class="form-control" id="contrato" name="contrato" value="<?php echo htmlspecialchars( $empresa["contrato"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" maxlength="80" />
          <div class="invalid-feedback">Informe o número do contrato.</div>
        </div>

        <div class="col-md-1">
          <label for="uf" class="form-label">UF</label>
          <input type="text" class="form-control" id="uf" name="uf" value="<?php echo htmlspecialchars( $empresa["uf"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" maxlength="2" />
          <div class="invalid-feedback">Informe a UF.</div>
        </div>

        <div class="col-md-3">
          <label for="numero_os" class="form-label">Número da OS</label>
          <input type="text" class="form-control" id="numero_os" name="numero_os" value="<?php echo htmlspecialchars( $empresa["numero_os"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" maxlength="60" />
          <div class="invalid-feedback">Informe o número da OS.</div>
        </div>

        <div class="col-md-3">
          <label for="status_os" class="form-label">Status da OS</label>
          <input type="text" class="form-control" id="status_os" name="status_os" value="<?php echo htmlspecialchars( $empresa["status_os"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" maxlength="80" />
          <div class="invalid-feedback">Informe o status da OS.</div>
        </div>

        <div class="col-md-4">
          <label for="consultor" class="form-label">Consultor</label>
          <input type="text" class="form-control" id="consultor" name="consultor" value="<?php echo htmlspecialchars( $empresa["consultor"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" />
          <div class="invalid-feedback">Informe o nome do consultor.</div>
        </div>

        <div class="col-md-3">
          <label for="telefone" class="form-label">Telefone</label>
          <input type="text" class="form-control" id="telefone" name="telefone" value="<?php echo htmlspecialchars( $empresa["telefone"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" />
          <div class="invalid-feedback">Informe o telefone.</div>
        </div>

        <div class="col-md-4">
          <label for="email" class="form-label">E-mail</label>
          <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars( $empresa["email"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" />
          <div class="invalid-feedback">Informe um e-mail válido.</div>
        </div>

        <div class="col-md-5">
          <label for="local_servico" class="form-label">Local do Serviço</label>
          <input type="text" class="form-control" id="local_servico" name="local_servico" value="<?php echo htmlspecialchars( $empresa["local_servico"] ?? '', ENT_COMPAT, 'UTF-8', FALSE ); ?>" />
          <div class="invalid-feedback">Informe o local de serviço.</div>
        </div>

      </div>
    </div>

    <div class="card-footer">
      <button class="btn btn-info" type="submit">Salvar</button>
    </div>
  </form>

  <script>
    (() => {
      'use strict';
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach((form) => {
        form.addEventListener('submit', (event) => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
</div>
