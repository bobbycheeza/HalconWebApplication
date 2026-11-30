<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
class CreateInvoiceSequencesTable extends Migration {
 public function up(){
  Schema::create('invoice_sequences',function(Blueprint $table){$table->unsignedInteger('id')->primary();$table->unsignedBigInteger('next_number');});
  $max=0;
  foreach(DB::table('orders')->pluck('invoice_number') as $invoice) if(preg_match('/^INV-(\d+)$/',$invoice,$m)) $max=max($max,(int)$m[1]);
  DB::table('invoice_sequences')->insert(['id'=>1,'next_number'=>$max+1]);
 }
 public function down(){Schema::dropIfExists('invoice_sequences');}
}
