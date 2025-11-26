<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->string('version');
            $table->text('changelog')->nullable();
            $table->string('webgl_path')->nullable();
            $table->string('video360_path')->nullable();
            $table->string('type')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('additional_zip_path')->nullable();
            $table->string('programmer_name')->nullable();
            $table->string('programmer_email')->nullable();
            $table->boolean('is_latest')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_versions');
    }
};
