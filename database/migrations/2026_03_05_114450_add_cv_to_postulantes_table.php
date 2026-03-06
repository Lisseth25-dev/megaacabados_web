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
    Schema::table('postulantes', function (Blueprint $table) {
        $table->string('cv')->nullable()->after('mensaje');
    });
}

public function down()
{
    Schema::table('postulantes', function (Blueprint $table) {
        $table->dropColumn('cv');
    });
}
};
