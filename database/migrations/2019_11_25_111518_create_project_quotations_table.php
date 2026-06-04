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
			$table->integer('id', true)->comment('見積りID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->integer('quotation_number')->comment('見積番号');
			$table->date('quoted_date')->comment('見積日');
			$table->integer('quoted_price')->nullable()->comment('見積金額');
			$table->integer('tax')->nullable()->comment('消費税');
			$table->date('expiration_date')->nullable()->comment('有効期限');
			$table->text('note', 65535)->nullable()->comment('特記事項');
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
