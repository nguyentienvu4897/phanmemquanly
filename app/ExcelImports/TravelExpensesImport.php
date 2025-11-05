<?php
namespace App\ExcelImports;

use App\Model\Common\Road;
use App\Model\Sale\TravelExpense;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Model\Common\Company;

class TravelExpensesImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row)
        {
            if (empty($row[0])) {
                $this->skip_rows++;
                continue;
            }

            $name = trim($row[0]);
            $fuel_cost = $this->stringToInt($row[1]);
            $travel_cost = $this->stringToInt($row[2]);

            $road = Road::where('name', $name)->first();
            $company_id = auth()->user()->info->company_id;
            $company = Company::find($company_id);
            if (!$road) {
                $this->skip_rows++;
                continue;
            }
            $travel_expense = TravelExpense::where('road_id', '=', $road->id)
                                            ->where('company_id', '=', $company_id)->first();
            $company->delivery_start_point_id = $road->start_point_id;
            $company->save();
            if(!$travel_expense) {
                $travel_expense = new TravelExpense();
                $travel_expense->company_id = $company_id;
                $travel_expense->road_id = $road->id;
                $travel_expense->total_cost = $fuel_cost + $travel_cost;
                $travel_expense->travel_cost = $travel_cost;
                $travel_expense->fuel_cost = $fuel_cost;
                $travel_expense->save();
            } else {
                $travel_expense->company_id = $company_id;
                $travel_expense->road_id = $road->id;
                $travel_expense->total_cost = $travel_cost + $fuel_cost;
                $travel_expense->travel_cost = $travel_cost;
                $travel_expense->fuel_cost = $fuel_cost;
                $travel_expense->save();
            }
            $this->import_rows++;
        }
    }

    public function startRow(): int
    {
        return 2;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function getImportCount(): int
    {
        return $this->import_rows;
    }

    public function getSkipCount(): int
    {
        return $this->skip_rows;
    }

    function stringToInt($input) {
      $input = trim($input);
      $input = str_replace(',', '', $input);
      $input = str_replace('.', '', $input);
      return (int) $input;
    }
}