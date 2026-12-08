<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Müştəriyə giriş məlumatı göndərmə jurnalı.
 * Parol, istifadəçi adı və giriş linki burada QƏSDƏN saxlanmır.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credential_mail_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('admin_email')->nullable();
            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();
            $table->string('project_name');
            $table->string('status', 16); // sent | failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credential_mail_logs');
    }
};
