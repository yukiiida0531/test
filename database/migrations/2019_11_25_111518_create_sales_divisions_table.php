<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesDivisionsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_divisions', function(Blueprint $table)
		{
			$table->integer('id')->primary()->comment('売上区分ID');
			$table->integer('sales_domain_id')->comment('売上ドメインID');
			$table->integer('number')->comment('順番');
			$table->string('name', 32)->comment('売上区分名');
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
		Schema::drop('sales_divisions');
	}

}
