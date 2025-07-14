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
//        Schema::disableForeignKeyConstraints();
        Schema::table("comments", function (Blueprint $table) {
            $table->dropForeign('comments_post_id_foreign');
        });
        Schema::dropIfExists('posts');
//        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('post_content');
            $table->string('image')->nullable();
            $table->unsignedInteger('likes')->nullable();
            $table->boolean('is_published')->default(1);
            $table->timestamps();

            $table->softDeletes();
        });

        Schema::table("comments", function (Blueprint $table) {
            $table->foreign("post_id")->references('id')->on("posts");
        });
    }
};
