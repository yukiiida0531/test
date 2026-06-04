<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectQuotationDetailsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_quotation_details', function(Blueprint $table)
		{
			$table->integer('id')->primary()->comment('プロジェクト見積り明細ID');
			$table->integer('project_quotation_id')->comment('プロジェクト見積りID');
			$table->integer('detail_number')->comment('番号');
			$table->string('name', 64)->comment('品名');
			$table->integer('quantity')->comment('数量');
			$table->integer('unit')->comment('単位');
			$table->integer('unit_price')->comment('単価');
			$table->integer('price')->comment('金額');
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
		Schema::drop('project_quotation_details');
	}

}
