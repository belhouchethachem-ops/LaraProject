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
        // 1. Rename product to events
        Schema::rename('product', 'events');

        // 2. Update events table
        Schema::table('events', function (Blueprint $table) {
            $table->renameColumn('prodId', 'id');
            $table->renameColumn('name', 'title');
            $table->dateTime('event_date')->nullable();
            $table->string('location')->nullable();
            $table->string('city')->nullable();
            $table->integer('total_tickets')->default(0);
            $table->integer('available_tickets')->default(0);
            $table->unsignedBigInteger('organizer_id')->nullable();
            $table->timestamps();
            
            // Rename descLong to description
            $table->renameColumn('descLong', 'description');
        });

        // Separate step for dropping columns to avoid issues with some DB drivers
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign('product_catid_foreign');
            $table->dropColumn(['catId', 'descShort', 'discountPerc', 'discounted']);
            $table->foreign('organizer_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 3. Update users table
        Schema::table('users', function (Blueprint $table) {
            $table->date('dob')->nullable(); // Date of birth
        });

        // 4. Create purchases table
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('event_id');
            $table->integer('quantity');
            $table->float('total_price');
            $table->string('payment_method');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('dob');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['organizer_id']);
        });

        Schema::rename('events', 'product');

        Schema::table('product', function (Blueprint $table) {
            $table->renameColumn('id', 'prodId');
            $table->renameColumn('title', 'name');
            $table->renameColumn('description', 'descLong');
            $table->unsignedBigInteger('catId')->nullable();
            $table->foreign('catId')->references('catId')->on('category');
            $table->string('descShort', 30)->nullable();
            $table->integer('discountPerc')->default(0);
            $table->tinyInteger('discounted')->default(0);
            $table->dropColumn(['event_date', 'location', 'city', 'total_tickets', 'available_tickets', 'organizer_id']);
        });
    }
};
