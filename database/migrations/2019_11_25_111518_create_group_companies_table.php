<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateGroupCompaniesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('group_companies', function(Blueprint $table)
		{
			$table->char('id', 1)->primary()->comment('グループ会社ID');
			$table->string('name', 32)->comment('グループ会社名');
			$table->text('postal_code', 65535)->comment('郵便番号');
			$table->text('address1', 65535)->comment('住所１');
			$table->text('address2', 65535)->comment('住所２');
			$table->text('tel', 65535)->comment('電話番号');
			$table->text('fax', 65535)->comment('FAX番号');
			$table->integer('starting_month')->comment('開始月');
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
		Schema::drop('group_companies');
	}

}
