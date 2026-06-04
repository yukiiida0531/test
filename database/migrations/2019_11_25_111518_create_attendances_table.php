<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAttendancesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('attendances', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('出退勤ID');
			$table->integer('user_id')->comment('社員ID');
			$table->date('date')->comment('出勤日');
			$table->char('start_time', 5)->nullable()->comment('出勤時間');
			$table->integer('start_time_updater')->nullable()->comment('出勤時間更新者');
			$table->boolean('is_direct_start')->default(0)->comment('直行');
			$table->char('end_time', 5)->nullable()->comment('退勤時間');
			$table->integer('end_time_updater')->nullable()->comment('退勤時間更新者');
			$table->boolean('is_direct_end')->default(0)->comment('直帰');
			$table->char('out_time', 5)->nullable()->comment('外出時間');
			$table->integer('out_time_updater')->nullable()->comment('外出時間更新者');
			$table->char('in_time', 5)->nullable()->comment('入室時間');
			$table->integer('in_time_updater')->nullable()->comment('入室時間更新者');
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
		Schema::drop('attendances');
	}

}
