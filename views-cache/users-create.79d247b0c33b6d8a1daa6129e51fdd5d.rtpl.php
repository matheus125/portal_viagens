<?php if(!class_exists('Rain\Tpl')){exit;}?><div class="card card-info card-outline mb-4">
  <!--begin::Header-->
  <div class="card-header">
    <div class="card-title">Funcionários</div>
  </div>

  <!--end::Header-->
  <!--begin::Form-->
  <form class="needs-validation" action="<?php echo appUrl('/admin/usuarios/create'); ?>" method="post">
    <?php echo csrfField(); ?>

    <!--begin::Body-->
    <div class="card-body">
      <!--begin::Row-->
      <div class="row g-3">
        <!--begin::Col-->
        <div class="col-md-6">
          <label for="validationCustom01" class="form-label">Nome</label>
          <input type="text" class="form-control" id="person" name="person" required />
          <div class="invalid-feedback">Informe o seu Nome!</div>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-6">
          <label for="validationCustom02" class="form-label">Telefone</label>
          <input type="text" class="form-control" id="nrphone" name="nrphone" data-inputmask='"mask": "(99) 99999-9999"' data-mask required />
          <div class="invalid-feedback">Informe seu Telefone!</div>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-6">
          <label for="validationCustomUsername" class="form-label">E-mail</label>
          <div class="input-group has-validation">
            <span class="input-group-text" id="inputGroupPrepend">@</span>
            <input type="email" class="form-control" name="email" id="email" aria-describedby="inputGroupPrepend"
              required />
            <div class="invalid-feedback">Informe seu E-mail.</div>
          </div>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-6">
          <label for="validationCustom03" class="form-label">Login</label>
          <input type="text" class="form-control" id="login" name="login" required />
          <div class="invalid-feedback">Informe seu Login.</div>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-md-6">
          <label for="validationCustom05" class="form-label">Senha</label>
          <input type="password" class="form-control" id="password" name="password" required />
          <div class="invalid-feedback">Informe sua Senha.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="tipo_usuario">Perfil</label>
          <select class="form-select" id="tipo_usuario" name="tipo_usuario">
            <option>Operador</option>
            <option>Consultor</option>
            <option>Financeiro</option>
            <option>Supervisor</option>
            <option>Administrador</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="status">Status</label>
          <select class="form-select" id="status" name="status">
            <option>Ativo</option>
            <option>Inativo</option>
            <option>Bloqueado</option>
          </select>
        </div>
        <!--end::Col-->

        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Body-->
    <!--begin::Footer-->
    <div class="checkbox">
      <label>
        <input type="checkbox" name="inadmin" value="1"> Acesso de Administrador
      </label>
    </div>
    <div class="card-footer">
      <button class="btn btn-info" type="submit">Salvar</button>
    </div>

    <!--end::Footer-->
  </form>
  <!--end::Form-->
  <!--begin::JavaScript-->
  <script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (() => {
      'use strict';

      // Fetch all the forms we want to apply custom Bootstrap validation styles to
      const forms = document.querySelectorAll('.needs-validation');

      // Loop over them and prevent submission
      Array.from(forms).forEach((form) => {
        form.addEventListener(
          'submit',
          (event) => {
            if (!form.checkValidity()) {
              event.preventDefault();
              event.stopPropagation();
            }

            form.classList.add('was-validated');
          },
          false,
        );
      });
    })();
  </script>
  <!--end::JavaScript-->
</div>
<!--end::Form Validation-->
