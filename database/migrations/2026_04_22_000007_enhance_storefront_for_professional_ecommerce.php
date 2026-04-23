<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->default('Dry Food')->after('name');
            $table->string('life_stage')->default('Adult')->after('category');
            $table->string('protein_source')->nullable()->after('life_stage');
            $table->string('package_size')->nullable()->after('protein_source');
            $table->string('badge')->nullable()->after('package_size');
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('customer_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('address_line')->nullable()->after('phone');
            $table->string('city')->nullable()->after('address_line');
            $table->string('postal_code')->nullable()->after('city');
            $table->text('notes')->nullable()->after('postal_code');
            $table->string('payment_method')->default('cash_on_delivery')->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name',
                'email',
                'phone',
                'address_line',
                'city',
                'postal_code',
                'notes',
                'payment_method',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'life_stage',
                'protein_source',
                'package_size',
                'badge',
                'is_featured',
            ]);
        });
    }
};
