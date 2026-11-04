<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('legacy_id')->nullable()->unique()->after('id');
            $table->string('login')->nullable()->unique()->after('email');
            $table->string('phone', 30)->nullable()->after('login');
            $table->string('cpf', 14)->nullable()->unique()->after('phone');
            $table->boolean('is_admin')->default(false)->after('password');
            $table->string('role')->default(UserRole::Operador->value)->after('is_admin');
            $table->string('status')->default(UserStatus::Ativo->value)->after('role');
            $table->unsignedInteger('failed_attempts')->default(0)->after('status');
            $table->timestamp('locked_until')->nullable()->after('failed_attempts');
            $table->timestamp('last_login_at')->nullable()->after('locked_until');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'legacy_id',
                'login',
                'phone',
                'cpf',
                'is_admin',
                'role',
                'status',
                'failed_attempts',
                'locked_until',
                'last_login_at',
            ]);
        });
    }
};
