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
    Schema::create('deliveries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('silo_id')->constrained()->cascadeOnDelete();
        $table->string('farmer_name');
        $table->decimal('tonnes', 8, 2);
        $table->date('delivered_on');
        $table->timestamps();
    });
}
};
