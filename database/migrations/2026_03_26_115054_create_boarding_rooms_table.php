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
    Schema::create('boarding_rooms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ad එක දාපු user
        $table->string('title');
        $table->decimal('price', 10, 2);
        $table->string('location');
        $table->string('gender');
        $table->string('contact');
        $table->text('description');
        $table->json('images')->nullable(); // පින්තූර කීපයක් store කරන්න JSON පාවිච්චි කරමු
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */

};
