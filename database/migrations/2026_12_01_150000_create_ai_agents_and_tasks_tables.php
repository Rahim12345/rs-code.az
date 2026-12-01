<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agents', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();          // kod adı: rashad, nigar ...
            $table->string('name');                    // Azərbaycan adı
            $table->string('role');                    // vəzifə: Direktor, Product Manager ...
            $table->string('department');              // şöbə açarı: rehberlik, destek, mehsul, marketinq, texniki
            $table->text('specialization')->nullable();// nə iş görür
            $table->json('companies')->nullable();     // xidmət etdiyi şirkət/layihələr
            $table->json('skills')->nullable();        // bağlı icazə kartları (skill slug-ları)
            $table->string('color', 9)->default('#34D399');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('ai_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->nullable()->constrained('ai_agents')->nullOnDelete();
            $table->string('company');                 // şirkət/layihə: ADPK, Corn, RSPOS ...
            $table->string('client_name')->nullable(); // kimdən gəlib
            $table->string('client_contact')->nullable();
            $table->string('channel', 30)->default('whatsapp'); // whatsapp, email, sayt, telefon, terminal
            $table->string('title');                   // qısa ad
            $table->text('request')->nullable();       // nə istəyib (tam mətn)
            $table->text('result')->nullable();        // nə edildi
            $table->string('status', 20)->default('yeni'); // yeni, icrada, gozleyir, bitdi, legv
            $table->string('priority', 10)->default('normal'); // asagi, normal, yuksek, tecili
            $table->timestamp('received_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('source_ref')->nullable()->unique(); // WhatsApp mesaj id və s. — təkrar yazılmasın
            $table->timestamps();

            $table->index(['status', 'received_at']);
            $table->index('company');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_tasks');
        Schema::dropIfExists('ai_agents');
    }
};
