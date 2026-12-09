<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->index();
            $table->string('company')->nullable();
            $table->text('project_description');
            $table->string('budget_range')->nullable();
            $table->string('timeline')->nullable();
            $table->string('file_attachment')->nullable();
            $table->enum('status', ['new', 'reviewing', 'accepted', 'rejected'])->default('new')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_requests');
    }
};
