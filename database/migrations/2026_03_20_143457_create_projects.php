<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('projects', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('company_id');

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('github_link')->nullable();
            $table->string('live_link')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->integer('order')->default(0);

            $table->timestamps();

            $table->foreign('company_id')
                ->references('id')
                ->on('experiences')
                ->onDelete('cascade');

            $table->index('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
