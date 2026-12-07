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
        Schema::table('company_settings', function (Blueprint $table) {
            $table->string('invoice_prefix')
                ->default('INV-')
                ->after('logo');

            $table->unsignedBigInteger('invoice_next_number')
                ->default(1001)
                ->after('invoice_prefix');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_prefix',
                'invoice_next_number',
            ]);
        });
    }
};
