<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('member_code', 20)->unique()->after('id');
            $table->text('bio')->nullable()->after('password');
        });

        Schema::create('novels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('genre', 50);
            $table->text('synopsis');
            $table->string('cover_gradient')->default('from-blue-900 via-indigo-800 to-cyan-700');
            $table->string('cover_icon')->default('book-open');
            $table->unsignedBigInteger('views_count')->default(0);
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->timestamps();
        });

        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('novel_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('chapter_number');
            $table->string('title');
            $table->longText('content');
            $table->timestamps();

            $table->unique(['novel_id', 'chapter_number']);
        });

        Schema::create('libraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('novel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('last_chapter_id')->nullable()->constrained('chapters')->nullOnDelete();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'novel_id']);
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('novel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
        Schema::dropIfExists('libraries');
        Schema::dropIfExists('chapters');
        Schema::dropIfExists('novels');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['member_code', 'bio']);
        });
    }
};
