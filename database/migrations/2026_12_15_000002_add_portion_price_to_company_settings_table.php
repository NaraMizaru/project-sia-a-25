<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPortionPriceToCompanySettingsTable extends Migration
{
    public function up()
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->decimal('default_portion_price', 15, 2)->default(10000)->after('primary_color');
        });
    }

    public function down()
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropColumn('default_portion_price');
        });
    }
}
