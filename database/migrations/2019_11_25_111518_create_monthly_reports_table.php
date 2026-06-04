<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateMonthlyReportsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('monthly_reports', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('月報ID');
			$table->integer('user_id')->comment('社員ID');
			$table->integer('year')->comment('年');
			$table->boolean('month')->comment('月');
			$table->integer('approval1_user_id')->nullable()->comment('承認ユーザ1');
			$table->date('approval1_date')->nullable()->comment('承認日1');
			$table->integer('approval2_user_id')->nullable()->comment('承認ユーザ2');
			$table->date('approval2_date')->nullable()->comment('承認日2');
			$table->integer('approval3_user_id')->nullable()->comment('承認ユーザ3');
			$table->date('approval3_date')->nullable()->comment('承認日3');
			$table->integer('approval4_user_id')->nullable()->comment('承認ユーザ4');
			$table->date('approval4_date')->nullable()->comment('承認日4');
			$table->integer('approval5_user_id')->nullable()->comment('承認ユーザ5');
			$table->date('approval5_date')->nullable()->comment('承認日5');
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
		Schema::drop('monthly_reports');
	}

}
