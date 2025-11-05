<?php

use App\Model\Accounting\DeclareDebtBeginning;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCodeToDeclareDebtBeginningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->string('code')->unique()->after('id')->nullable();
        });
        $rows = DeclareDebtBeginning::all();
        foreach ($rows as $row) {
            if (!$row->code) {
                $row->code = DeclareDebtBeginning::generateCode();
                $row->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->dropColumn('code');
        });
    }
}
