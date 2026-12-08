<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Giriş məlumatı qaralamaları. PAROL SAHƏSİ QƏSDƏN YOXDUR —
 * parolu admin göndərmə anında özü yazır.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credential_mail_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();
            $table->string('project_name');
            $table->string('login_url', 500)->nullable();
            $table->string('username')->nullable();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credential_mail_drafts');
    }
};
