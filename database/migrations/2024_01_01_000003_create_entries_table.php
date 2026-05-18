<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->date('entry_date');
            $table->string('type');
            $table->string('title');
            $table->longText('body')->nullable();

            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('mood')->nullable();
            $table->json('tags')->nullable();
            $table->json('contact_ids')->nullable();

            $table->boolean('is_private')->default(true);
            $table->boolean('is_starred')->default(false);

            $table->date('remind_on')->nullable();
            $table->boolean('reminder_sent')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'entry_date']);
            $table->index(['user_id', 'type']);
            $table->index(['user_id', 'mood']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entries');
    }
};
