<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tapşırıq sübut arxivi (Rahim, 15.12.2026): hər tapşırığın gəldiyi mesajın kim, hansı nömrə/e-poçt,
 * hansı söhbət, nə vaxt, orijinal mətn və faylı (sha256 ilə). Tapşırıq silinsə də sübut qalır (FK yoxdur).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_task_evidence', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('task_id')->index();
            $table->string('kanal', 30);                 // whatsapp, instagram, email, panel, terminal ...
            $table->string('hesab', 60)->nullable();     // qəbul edən hesab: 06 07, 99 89, IG @vuvaz_
            $table->string('gonderen', 190)->nullable(); // göndərənin adı
            $table->string('telefon', 40)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('chat', 190)->nullable();     // söhbət / qrup adı
            $table->boolean('is_group')->default(false);
            $table->string('chat_id', 190)->nullable();
            $table->string('mesaj_id', 190)->nullable();
            $table->string('mesaj_tipi', 30)->nullable(); // chat, ptt, image, document, video ...
            $table->timestamp('mesaj_vaxti')->nullable(); // mesajın orijinal vaxtı (Asia/Baku)
            $table->longText('metn')->nullable();
            $table->longText('transkript')->nullable();   // səsli mesajın mətni
            $table->string('disk', 30)->nullable();
            $table->string('fayl_yolu', 500)->nullable(); // rs-code-tasks/YYYY/MM/sirket/task-id/...
            $table->string('fayl_adi', 255)->nullable();
            $table->string('mime', 120)->nullable();
            $table->unsignedBigInteger('olcu')->nullable();
            $table->char('sha256', 64)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['task_id', 'mesaj_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_task_evidence');
    }
};
