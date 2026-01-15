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
    Schema::table('equipements', function (Blueprint $table) {
        $table->string('image')->nullable();  // Colonne image de type string, elle sera nullable
    });
}

public function down()
{
    Schema::table('equipements', function (Blueprint $table) {
        $table->dropColumn('image');
    });
}
};
