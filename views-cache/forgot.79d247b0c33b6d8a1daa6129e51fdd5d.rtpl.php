<?php if(!class_exists('Rain\Tpl')){exit;}?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recuperar senha - Viagem+</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { min-height: 100vh; background: #f4f7fb; display: grid; place-items: center; }
    .auth-card { width: min(440px, calc(100vw - 32px)); border: 0; box-shadow: 0 18px 55px rgba(11,36,71,.12); }
    .brand-mark { color: #0b2447; font-weight: 700; }
  </style>
</head>
<body>
  <main class="card auth-card">
    <div class="card-body p-4">
      <a href="<?php echo appUrl('/admin/login/'); ?>" class="brand-mark fs-4 text-decoration-none">Viagem+</a>
      <h1 class="h4 mt-4 mb-2">Recuperar senha</h1>

      <?php if( $error != '' ){ ?>

      <div class="alert alert-danger"><?php echo htmlspecialchars( $error, ENT_COMPAT, 'UTF-8', FALSE ); ?></div>
      <?php } ?>

      <?php if( $success != '' ){ ?>

      <div class="alert alert-success"><?php echo htmlspecialchars( $success, ENT_COMPAT, 'UTF-8', FALSE ); ?></div>
      <?php } ?>


      <form method="post" action="<?php echo appUrl('/admin/forgot/'); ?>">
        <?php echo csrfField(); ?>

        <div class="mb-3">
          <label class="form-label" for="email">E-mail cadastrado</label>
          <input class="form-control" id="email" name="email" type="email" required autofocus>
        </div>
        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-key me-1"></i> Gerar senha temporaria
        </button>
      </form>

      <div class="mt-3">
        <a href="<?php echo appUrl('/admin/login/'); ?>" class="text-decoration-none">Voltar ao login</a>
      </div>
    </div>
  </main>
</body>
</html>
