<?php if(!class_exists('Rain\Tpl')){exit;}?><!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Agência Viagem+</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

  <!-- AdminLTE 4 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css" />

  <!-- OverlayScrollbars -->
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" />

  <!-- Custom Styles -->
  <style>
    body.login-page {
      background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
      background-size: cover;
      background-position: center;
      font-family: 'Roboto', sans-serif;
    }

    .login-box {
      backdrop-filter: blur(6px);
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    }

    .card-header a {
      font-size: 1.8rem;
      font-weight: bold;
      color: #007bff;
      text-decoration: none;
    }

    .card-header a i {
      margin-right: 8px;
    }

    .login-box-msg {
      font-size: 1rem;
      font-weight: 500;
    }

    .form-floating>.form-control:focus~label {
      opacity: 1;
      transform: scale(0.85) translateY(-1.5rem) translateX(0.15rem);
    }
  </style>
</head>

<body class="login-page bg-body-secondary"
  style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e'); background-size: cover; background-position: center;">

  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="login-box" style="width: 100%; max-width: 420px;">
      <div class="card card-outline card-primary shadow-sm rounded-4">
        <div class="card-header text-center bg-white border-bottom-0">
          <a href="<?php echo appUrl('/admin/login/'); ?>" class="fs-4 fw-bold text-dark text-decoration-none">
            <i class="fas fa-plane-departure me-2"></i> Agência Viagem+
          </a>
        </div>

        <div class="card-body p-4">
          <p class="login-box-msg text-center mb-3">Entre para iniciar sua sessão</p>

          <form action="<?php echo appUrl('/admin/login/'); ?>" method="post">
            <?php echo csrfField(); ?>

            <?php if( $error != '' ){ ?>

            <div class="alert alert-danger">
              <?php echo htmlspecialchars( $error, ENT_COMPAT, 'UTF-8', FALSE ); ?>

            </div>
            <?php } ?>


            <!-- Email -->
            <div class="input-group mb-3">
              <div class="form-floating flex-fill">
                <input id="login" type="text" class="form-control" name="login" placeholder="CPF ou email" required />
                <label for="login">CPF ou e-mail</label>
              </div>
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            </div>

            <!-- Senha -->
            <div class="input-group mb-3">
              <div class="form-floating flex-fill">
                <input id="password" type="password" class="form-control" name="password" placeholder="Sua senha"
                  required />
                <label for="password">Senha</label>
              </div>
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>

            <!-- Opções -->
            <div class="row mb-3">
              <div class="col-6 d-flex align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="rememberMe" />
                  <label class="form-check-label" for="rememberMe">Lembrar-me</label>
                </div>
              </div>
              <div class="col-6">
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
              </div>
            </div>
          </form>

          <div class="text-center">
            <a href="<?php echo appUrl('/admin/forgot/'); ?>">Esqueceu sua senha?</a><br />
            <a href="#">Criar nova conta</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- OverlayScrollbars -->
  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"></script>

  <!-- Popper.js + Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

  <!-- AdminLTE JS -->
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

  <!-- Scrollbar Config -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const sidebarWrapper = document.querySelector('.sidebar-wrapper');
      if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
          scrollbars: {
            theme: 'os-theme-light',
            autoHide: 'leave',
            clickScroll: true,
          },
        });
      }
    });
  </script>
</body>


</html>
