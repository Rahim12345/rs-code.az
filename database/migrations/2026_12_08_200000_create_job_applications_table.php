<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rahimin şəxsi iş axtarışı — tapılan vakansiyalar və müraciətlər.
 * url UNIQUE: eyni vakansiyaya iki dəfə müraciət olmasın.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('source', 60)->index();
            $table->string('external_id', 120)->nullable();
            $table->string('url', 500)->unique();
            $table->string('title');
            $table->string('company')->nullable();
            $table->string('salary', 120)->nullable();
            $table->string('location', 120)->nullable();
            $table->date('published_at')->nullable();
            $table->date('deadline_at')->nullable()->index();
            $table->string('contact_email')->nullable();
            $table->enum('apply_method', ['email', 'form', 'site'])->nullable();
            $table->enum('status', [
                'tapildi', 'qaralama', 'gonderildi', 'cavab_geldi', 'musahibe',
                'teklif', 'imtina', 'kecdi', 'atlandi',
            ])->default('tapildi')->index();
            $table->dateTime('applied_at')->nullable();
            $table->dateTime('response_at')->nullable();
            $table->text('letter')->nullable();
            $table->string('cv_file')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
