<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTasksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tasks', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('タスクID');
			$table->integer('sort_number')->comment('ソート番号');
			$table->string('name', 20)->comment('タスク名');
			$table->boolean('progress')->comment('進捗有無');
			$table->string('chart_color1', 10)->comment('チャート色1');
			$table->string('chart_color2', 10)->comment('チャート色2');
			$table->string('text_color', 10)->comment('テキスト色');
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
		Schema::drop('tasks');
	}

}
