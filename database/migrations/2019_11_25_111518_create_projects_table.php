<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('projects', function(Blueprint $table)
		{
			$table->char('id', 7)->primary()->comment('プロジェクトID');
			$table->char('group_company_id', 1)->comment('グループ会社ID');
			$table->integer('sales_domain_id')->comment('売上ドメインID');
			$table->integer('sales_division_id')->comment('売上区分ID');
			$table->integer('company_id')->comment('会社ID');
			$table->integer('bill_type')->comment('請求種別');
			$table->integer('bill_display_month')->nullable()->comment('請求表示月');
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
		Schema::drop('projects');
	}

}
