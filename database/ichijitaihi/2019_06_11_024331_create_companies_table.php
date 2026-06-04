<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCompaniesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('companies', function(Blueprint $table)
		{
			$table->increments('id')->comment('取引先ID');
			$table->string('name', 64)->comment('取引先名');
			$table->string('kana', 128)->comment('フリガナ');
			$table->string('abbreviation', 64)->comment('略称');
			$table->string('zip_code', 7)->comment('郵便番号');
			$table->string('prefecture', 10)->comment('都道府県');
			$table->string('city', 32)->comment('市区町村');
			$table->string('address', 128)->comment('番地・ビル等');
			$table->string('tel', 13)->comment('電話番号');
			$table->string('fax', 13)->nullable()->comment('FAX番号');
			$table->integer('user_id')->comment('担当者ID');
			$table->string('transfer_to', 64)->comment('振込先');
			$table->text('note', 65535)->nullable()->comment('備考');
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
		Schema::drop('companies');
	}

}
