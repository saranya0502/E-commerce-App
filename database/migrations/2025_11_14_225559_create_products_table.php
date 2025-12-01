<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
        // categories tables in this project are named main_categories, sub_categories, child_categories
        $table->foreignId('category_id')->constrained('main_categories')->onDelete('cascade');

        // subcategory and childcategory foreign keys
        $table->foreignId('subcategory_id')->nullable()->constrained('sub_categories')->nullOnDelete();
        $table->foreignId('childcategory_id')->nullable()->constrained('child_categories')->nullOnDelete();

        $table->string('productname');
        $table->string('slug');
        $table->string('sku');
        $table->text('short_description')->nullable();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->decimal('discount_price', 10, 2)->nullable();
        $table->boolean('taxable')->default(true);
        $table->decimal('tax_rate', 5, 2)->default(0);
        $table->decimal('weight', 10, 2)->default(0);
        $table->string('dimensions')->nullable();
        $table->integer('stock')->default(0);
        $table->string('stock_status')->default('in_stock');
        $table->boolean('status')->default(true);
        $table->boolean('featured')->default(false);
        $table->text('productimage')->nullable();
        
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
        Schema::dropIfExists('products');
    }
};
