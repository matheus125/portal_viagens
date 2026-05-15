<?php if(!class_exists('Rain\Tpl')){exit;}?><main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h3 class="mb-0">Nova Solicitacao de Viagem</h3>
        </div>
        <div class="col-sm-6 text-sm-end">
          <a href="<?php echo appUrl('/admin/viagens'); ?>" class="btn btn-outline-secondary">Voltar</a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <form action="<?php echo appUrl('/admin/viagens/create'); ?>" method="post" class="needs-validation" novalidate>
        <?php echo csrfField(); ?>


        <div class="row g-3">
          <div class="col-12 col-xl-8">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Dados da viagem</h3>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="empresa_id">Empresa / Orgao</label>
                    <select class="form-select" id="empresa_id" name="empresa_id">
                      <option value="">Selecionar</option>
                      <?php $counter1=-1;  if( isset($empresas) && ( is_array($empresas) || $empresas instanceof Traversable ) && sizeof($empresas) ) foreach( $empresas as $key1 => $value1 ){ $counter1++; ?>

                      <option value="<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?>"><?php echo htmlspecialchars( $value1["razao_social"], ENT_COMPAT, 'UTF-8', FALSE ); ?> <?php echo htmlspecialchars( $value1["orgao"], ENT_COMPAT, 'UTF-8', FALSE ); ?></option>
                      <?php } ?>

                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="orcamento_id">Orcamento</label>
                    <select class="form-select" id="orcamento_id" name="orcamento_id">
                      <option value="">Sem orcamento vinculado</option>
                      <?php $counter1=-1;  if( isset($orcamentos) && ( is_array($orcamentos) || $orcamentos instanceof Traversable ) && sizeof($orcamentos) ) foreach( $orcamentos as $key1 => $value1 ){ $counter1++; ?>

                      <option value="<?php echo htmlspecialchars( $value1["id"], ENT_COMPAT, 'UTF-8', FALSE ); ?>"><?php echo htmlspecialchars( $value1["localizador"], ENT_COMPAT, 'UTF-8', FALSE ); ?> - <?php echo htmlspecialchars( $value1["origem"], ENT_COMPAT, 'UTF-8', FALSE ); ?> / <?php echo htmlspecialchars( $value1["destino"], ENT_COMPAT, 'UTF-8', FALSE ); ?></option>
                      <?php } ?>

                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="origem">Origem</label>
                    <input class="form-control" id="origem" name="origem" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="destino">Destino</label>
                    <input class="form-control" id="destino" name="destino" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="data_ida">Ida</label>
                    <input class="form-control" type="datetime-local" id="data_ida" name="data_ida">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="data_volta">Volta</label>
                    <input class="form-control" type="datetime-local" id="data_volta" name="data_volta">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="companhia">Companhia</label>
                    <input class="form-control" id="companhia" name="companhia">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="classe">Classe</label>
                    <input class="form-control" id="classe" name="classe" placeholder="Economica, Executiva">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="bagagem">Bagagem</label>
                    <input class="form-control" id="bagagem" name="bagagem">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="escalas">Escalas</label>
                    <input class="form-control" id="escalas" name="escalas">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="localizador">Localizador</label>
                    <input class="form-control" id="localizador" name="localizador">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="valor_total">Valor total</label>
                    <input class="form-control" id="valor_total" name="valor_total" inputmode="decimal" placeholder="0,00">
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="observacoes">Observacoes</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                  </div>
                </div>
              </div>
              <div class="card-footer text-end">
                <button class="btn btn-primary" type="submit">Criar solicitacao</button>
              </div>
            </div>
          </div>

          <div class="col-12 col-xl-4">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Passageiros</h3>
              </div>
              <div class="card-body" style="max-height: 520px; overflow:auto;">
                <?php $counter1=-1;  if( isset($passageiros) && ( is_array($passageiros) || $passageiros instanceof Traversable ) && sizeof($passageiros) ) foreach( $passageiros as $key1 => $value1 ){ $counter1++; ?>

                <div class="form-check border-bottom py-2">
                  <input class="form-check-input" type="checkbox" name="passageiros[]" value="<?php echo htmlspecialchars( $value1["id_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?>" id="passageiro_<?php echo htmlspecialchars( $value1["id_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?>">
                  <label class="form-check-label" for="passageiro_<?php echo htmlspecialchars( $value1["id_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?>">
                    <strong><?php echo htmlspecialchars( $value1["nome_passageiros"], ENT_COMPAT, 'UTF-8', FALSE ); ?></strong><br>
                    <small class="text-secondary"><?php echo htmlspecialchars( $value1["email"], ENT_COMPAT, 'UTF-8', FALSE ); ?></small>
                  </label>
                </div>
                <?php } ?>

              </div>
              <div class="card-footer">
                <a href="<?php echo appUrl('/admin/passageiros/create'); ?>" class="btn btn-outline-primary w-100">Cadastrar passageiro</a>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>
