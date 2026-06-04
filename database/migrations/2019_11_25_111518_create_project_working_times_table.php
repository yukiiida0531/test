<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectWorkingTimesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_working_times', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('プロジェクト作業時間ID');
			$table->integer('project_task_id')->comment('プロジェクトタスクID');
			$table->date('worked_date')->comment('作業日時');
			$table->integer('working_time')->comment('作業時間');
			$table->integer('progress_rate')->nullable()->comment('進捗率');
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
		Schema::drop('project_working_times');
	}

}
