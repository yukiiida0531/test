<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBaseTimesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('base_times', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('基準時間ID');
			$table->integer('user_id')->comment('社員ID');
			$table->date('started_date')->comment('適用開始日');
			$table->date('ended_date')->comment('適用終了日');
			$table->time('start_time')->comment('始業時間');
			$table->time('am_end_time')->comment('午前終了時間');
			$table->time('pm_start_time')->comment('午後開始時間');
			$table->time('end_time')->comment('終業時間');
			$table->time('break_start_time1')->nullable()->comment('休憩開始時間1');
			$table->time('break_end_time1')->nullable()->comment('休憩終了時間1');
			$table->time('break_start_time2')->nullable()->comment('休憩開始時間2');
			$table->time('break_end_time2')->nullable()->comment('休憩終了時間2');
			$table->time('break_start_time3')->nullable()->comment('休憩開始時間3');
			$table->time('break_end_time3')->nullable()->comment('休憩終了時間3');
			$table->time('break_start_time4')->nullable()->comment('休憩開始時間4');
			$table->time('break_end_time4')->nullable()->comment('休憩終了時間4');
			$table->time('break_start_time5')->nullable()->comment('休憩開始時間5');
			$table->time('break_end_time5')->nullable()->comment('休憩終了時間5');
			$table->time('break_start_time6')->nullable()->comment('休憩開始時間6');
			$table->time('break_end_time6')->nullable()->comment('休憩終了時間6');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('base_times');
	}

}
