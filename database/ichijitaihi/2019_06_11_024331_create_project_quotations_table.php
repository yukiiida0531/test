<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectQuotationsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_quotations', function(Blueprint $table)
		{
			$table->integer('id')->primary()->comment('見積りID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->integer('quotation_number')->comment('見積り番号');
			$table->date('quoted_date')->comment('見積り日');
			$table->integer('quoted_price')->comment('見積り金額');
			$table->text('note', 65535)->comment('備考');
			$table->boolean('is_confirmed')->default(0);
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
		Schema::drop('project_quotations');
	}

}
