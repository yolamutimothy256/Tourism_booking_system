<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('Full name');
            $table->string('Phone number');
            $table->string('Email');
            $table->string('WhatsApp');
            $table->string('Event type');
            $table->dateTime('Pickup date');
            $table->timestamp('Pickup time');
            $table->string('Order type');
            $table->string('Delivery location');
            $table->string('What would you like');
            $table->string('Flavour');
            $table->string('Size / weight');
            $table->string('Approx_servings');
            $table->integer('Budget (UGX)');
            $table->text('Message on cake');
            $table->text('Design idea &amp; extra details');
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
        Schema::dropIfExists('orders');
    }
}
