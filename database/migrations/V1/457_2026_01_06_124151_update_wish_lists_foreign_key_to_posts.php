<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('wish_lists', function (Blueprint $table) {
            // Drop the old foreign key constraint
            //$table->dropForeign(['post_id']);
            
            // Add the new foreign key constraint pointing to posts table
           /*  $table->foreign('post_id')
                ->references('id')
                ->on('posts')
                ->onDelete('cascade'); */
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down()
    {
        /* Schema::table('wish_lists', function (Blueprint $table) {
            $table->dropForeign(['post_id']);
            $table->foreign('post_id')
                ->references('id')
                ->on('products')
                ->onDelete('cascade');
        }); */
    }
};
