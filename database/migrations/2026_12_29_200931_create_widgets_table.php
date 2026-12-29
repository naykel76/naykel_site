<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('widgets', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('user_id')->constrained();
            $table->foreignId('parent_id')->nullable()->constrained('widgets');

            // Text
            $table->string('code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('headline')->nullable();
            $table->mediumText('overview')->nullable();
            $table->mediumText('highlights')->nullable();
            $table->longText('content')->nullable();

            // Files
            $table->string('image_name')->nullable();
            $table->string('file_name')->nullable();

            // Yes or no
            $table->boolean('is_active')->default(true);

            // Choices
            $table->string('status')->nullable();
            $table->string('department')->nullable();

            // Numbers
            $table->unsignedInteger('position')->default(0);
            $table->unsignedBigInteger('price')->nullable();

            // Structured data
            $table->json('extra_data')->nullable();

            // Dates
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
    }
};
