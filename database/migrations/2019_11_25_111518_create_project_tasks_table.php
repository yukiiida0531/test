<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectTasksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_tasks', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('プロジェクトタスクID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->integer('task_number')->comment('タスク番号');
			$table->integer('user_id')->comment('社員ID');
			$table->integer('task_id')->comment('タスクID');
			$table->date('started_date')->nullable()->comment('開始日');
			$table->date('ended_date')->nullable()->comment('終了日');
			$table->integer('unit_price')->nullable()->comment('単金');
			$table->integer('quoted_man_days_cost')->nullable()->comment('見積工数');
			$table->softDeletes()->comment('削除日時');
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
		Schema::drop('project_tasks');
	}

}
