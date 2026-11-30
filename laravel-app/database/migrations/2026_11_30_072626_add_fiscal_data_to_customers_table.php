<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFiscalDataToCustomersTable extends Migration
{
    public function up()
    {
        Schema::table('customers',function(Blueprint $table)
        {
            $table->string('tax_id',13)->nullable();
            $table->string('fiscal_name')->nullable();
            $table->text('fiscal_address')->nullable();
            $table->string('fiscal_regime')->nullable();
            $table->string('fiscal_zip_code',5)->nullable();
        });
    }

    public function down()
    {
        Schema::table('customers',function(Blueprint $table)
        {
            $table->dropColumn([
                'tax_id',
                'fiscal_name',
                'fiscal_address',
                'fiscal_regime',
                'fiscal_zip_code'
            ]);
        });
    }
}