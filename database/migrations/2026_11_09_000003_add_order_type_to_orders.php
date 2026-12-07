<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedTinyInteger('table_number')->nullable()->change();
            $table->enum('order_type', ['dine_in', 'take_away'])
                ->default('dine_in')
                ->after('table_number');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_type');
            $table->unsignedTinyInteger('table_number')->nullable(false)->change();
        });
    }
};
