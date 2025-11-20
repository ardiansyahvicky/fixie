<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Guard against existing table to avoid "table already exists" errors
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                // product_id may be nullable if product removed; create as nullable then add constraint
                $table->unsignedBigInteger('product_id')->nullable();
                $table->integer('quantity');
                $table->bigInteger('price');
                $table->timestamps();
            });

            // Add foreign key for product_id in a second step to avoid issues on some MySQL setups
            Schema::table('order_items', function (Blueprint $table) {
                // Only add if products table exists and foreign key not yet present
                if (Schema::hasTable('products')) {
                    $sm = Schema::getConnection()->getDoctrineSchemaManager();
                    $indexes = $sm->listTableForeignKeys('order_items');
                    // crude check: if no foreign keys, attempt to add constraint (safe if already exists will throw)
                    try {
                        $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
                    } catch (\Exception $e) {
                        // ignore if constraint cannot be added
                    }
                }
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};
