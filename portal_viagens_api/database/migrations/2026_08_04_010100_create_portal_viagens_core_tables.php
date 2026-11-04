<?php

use App\Enums\EmpresaStatus;
use App\Enums\FinanceiroStatus;
use App\Enums\FinanceiroTipo;
use App\Enums\OrcamentoStatus;
use App\Enums\PassageiroStatus;
use App\Enums\ViagemStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('razao_social', 180);
            $table->string('nome_fantasia', 180)->nullable();
            $table->string('cnpj', 18)->nullable()->unique();
            $table->string('codigo_empresa', 30)->nullable();
            $table->string('orgao', 160)->nullable();
            $table->string('contrato', 80)->nullable();
            $table->string('responsavel', 160)->nullable();
            $table->string('telefone', 30)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('endereco', 220)->nullable();
            $table->string('cidade', 120)->nullable();
            $table->char('uf', 2)->nullable();
            $table->string('numero_os', 60)->nullable();
            $table->string('status_os', 80)->nullable();
            $table->string('consultor', 160)->nullable();
            $table->string('local_servico', 180)->nullable();
            $table->string('centro_custo', 120)->nullable();
            $table->decimal('limite_orcamento', 12)->default(0);
            $table->string('status')->default(EmpresaStatus::Ativa->value)->index();
            $table->timestamps();
        });

        Schema::create('orcamentos', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('empresa_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->string('localizador', 60)->nullable();
            $table->string('status')->default(OrcamentoStatus::Pendente->value)->index();
            $table->dateTime('data_emissao')->nullable();
            $table->string('origem', 120);
            $table->string('destino', 120);
            $table->string('duracao', 60)->nullable();
            $table->string('escalas', 120)->nullable();
            $table->string('bagagem', 120)->nullable();
            $table->string('familia', 120)->nullable();
            $table->string('classe', 80)->nullable();
            $table->string('companhia', 120)->nullable();
            $table->dateTime('validade')->nullable();
            $table->decimal('tarifa', 12)->default(0);
            $table->decimal('taxa', 12)->default(0);
            $table->decimal('tx_embarque', 12)->default(0);
            $table->decimal('total', 12)->default(0);
            $table->timestamps();
        });

        Schema::create('passageiros', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('empresa_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->foreignId('orcamento_id')->nullable()->constrained('orcamentos')->nullOnDelete();
            $table->string('nome_passageiros', 180);
            $table->string('cpf', 14)->nullable()->unique();
            $table->string('rg', 30)->nullable();
            $table->date('data_nascimento')->nullable();
            $table->string('sexo', 30)->nullable();
            $table->string('telefone', 30)->nullable();
            $table->string('email', 160)->nullable()->index();
            $table->string('cargo', 120)->nullable();
            $table->string('assento', 20)->nullable();
            $table->decimal('valor', 12)->default(0);
            $table->string('status')->default(PassageiroStatus::Ativo->value)->index();
            $table->timestamps();
        });

        Schema::create('viagens', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('empresa_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->foreignId('orcamento_id')->nullable()->constrained('orcamentos')->nullOnDelete();
            $table->foreignId('consultor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('origem', 120);
            $table->string('destino', 120);
            $table->dateTime('data_ida')->nullable()->index();
            $table->dateTime('data_volta')->nullable();
            $table->string('companhia', 120)->nullable();
            $table->string('classe', 80)->nullable();
            $table->string('escalas', 120)->nullable();
            $table->string('bagagem', 120)->nullable();
            $table->string('localizador', 80)->nullable();
            $table->string('status')->default(ViagemStatus::Solicitacao->value)->index();
            $table->decimal('valor_total', 12)->default(0);
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });

        Schema::create('passageiro_viagem', function (Blueprint $table): void {
            $table->foreignId('viagem_id')->constrained('viagens')->cascadeOnDelete();
            $table->foreignId('passageiro_id')->constrained('passageiros')->cascadeOnDelete();
            $table->string('assento', 20)->nullable();
            $table->string('ticket', 80)->nullable();
            $table->decimal('valor', 12)->default(0);
            $table->timestamps();
            $table->primary(['viagem_id', 'passageiro_id']);
        });

        Schema::create('emissoes', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('viagem_id')->constrained('viagens')->cascadeOnDelete();
            $table->string('localizador', 80)->nullable();
            $table->string('ticket', 80)->nullable();
            $table->string('qr_code')->nullable();
            $table->string('pdf_path')->nullable();
            $table->dateTime('data_emissao')->useCurrent();
            $table->foreignId('emitido_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('lancamentos_financeiros', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('empresa_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->foreignId('viagem_id')->nullable()->constrained('viagens')->nullOnDelete();
            $table->string('tipo')->default(FinanceiroTipo::Receber->value)->index();
            $table->string('centro_custo', 120)->nullable();
            $table->string('descricao', 220);
            $table->decimal('valor_total', 12)->default(0);
            $table->date('data_vencimento')->nullable()->index();
            $table->date('data_pagamento')->nullable();
            $table->string('status')->default(FinanceiroStatus::Aberto->value)->index();
            $table->timestamps();
        });

        Schema::create('configuracoes', function (Blueprint $table): void {
            $table->id();
            $table->string('chave', 120)->unique();
            $table->text('valor')->nullable();
            $table->string('tipo', 60)->default('string');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('modulo', 80);
            $table->string('acao', 120);
            $table->json('payload')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->index(['modulo', 'acao']);
        });

        Schema::create('alertas_operacionais', function (Blueprint $table): void {
            $table->id();
            $table->string('titulo', 180);
            $table->string('tipo', 80);
            $table->date('data_referencia')->nullable();
            $table->boolean('resolvido')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertas_operacionais');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('configuracoes');
        Schema::dropIfExists('lancamentos_financeiros');
        Schema::dropIfExists('emissoes');
        Schema::dropIfExists('passageiro_viagem');
        Schema::dropIfExists('viagens');
        Schema::dropIfExists('passageiros');
        Schema::dropIfExists('orcamentos');
        Schema::dropIfExists('empresas');
    }
};
