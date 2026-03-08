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
        Schema::create('meeting_actions', function (Blueprint $table) {
            $table->id();
            $table->integer('id_meeting')->index();
            $table->integer('id_user')->index();
            $table->string('title', 150);
            $table->text('description');
            $table->dateTime('due_date');
            $table->enum('status', ['pending', 'in_progress', 'completed']);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_actions');
    }
};
