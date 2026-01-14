<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonitoringsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monitorings', function (Blueprint $table) {
            $table->id();
            $table->string('sn');
            $table->integer('light');
            $table->float('ph');
            $table->integer('tds');
            $table->float('humidity');
            $table->float('temperature');
            $table->integer('water_level');
            $table->date('dgw');
            $table->time('tgw');
            $table->unsignedInteger('delay');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('monitorings');
    }
}
