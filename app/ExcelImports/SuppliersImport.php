<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Model\Sale\Supplier;
use App\Model\Sale\CustomerGroup;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use App\Model\Sale\SupplierDeputy;
use App\Model\Sale\SupplierContact;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SuppliersImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];
    protected $start_row = 2;

    private $type = [
        'Cá nhân' => 1,
        'Tổ chức' => 2
    ];

    public function collection(Collection $rows)
    {
        $current_type = null;
        $current_supplier = null;
        foreach ($rows as $index => $row)
        {
            $name = trim($row[0]);
            $type = trim($row[1]);
            if (!empty($type)) $current_type = $type;
            $group = trim($row[2]);
            $mobile = trim($row[3]);
            $id_card = trim($row[4]);
            $tax_code = trim($row[5]);
            $fax = trim($row[6]);
            $deputy_name = trim($row[7]);
            $deputy_role = trim($row[8]);
            $invoice_export_address = trim($row[9]);
            $contact_name = trim($row[10]);
            $contact_role = trim($row[11]);
            $contact_phones = trim($row[12]);
            $nation = trim($row[13]);
            $province = trim($row[14]);
            $district = trim($row[15]);
            $ward = trim($row[16]);
            $hamlet = trim($row[17]);
            $apartment_number = trim($row[18]);
            $account_number = trim($row[19]);
            $account_name = trim($row[20]);
            $bank_name = trim($row[21]);
            $bank_province = trim($row[22]);
            $bank_branch = trim($row[23]);

            if (!empty($name)) {
                if (empty($type) || empty($group) || empty($nation) || empty($province) || empty($district) || empty($ward)) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                    continue;
                }

                if (!isset($this->type[$type])) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Đối tượng không hợp lệ']);
                    continue;
                }

                $exist_group = CustomerGroup::where('name', $group)->first();
                if (!$exist_group) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Nhóm khách hàng không tồn tại']);
                    continue;
                }

                $exist_nation = Nation::where('name', $nation)->first();
                if (!$exist_nation) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Quốc gia không tồn tại']);
                    continue;
                }

                $exist_province = Province::where('name', $province)->where('nation_id', $exist_nation->id)->first();
                if (!$exist_province) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Tỉnh/Tp không tồn tại']);
                    continue;
                }

                if (!empty($bank_province)) {
                    $exist_bank_province = Province::where('name', $bank_province)->first();
                    if (!$exist_bank_province) {
                        array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Tỉnh/Tp (ngân hàng) không tồn tại']);
                        continue;
                    }
                }

                $exist_district = District::where('name', $district)->where('province_id', $exist_province->id)->first();
                if (!$exist_district) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Quận/Huyện/Thị xã không tồn tại']);
                    continue;
                }

                $exist_ward = Ward::where('name', $ward)->where('district_id', $exist_district->id)->first();
                if (!$exist_ward) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Phường/Xã/Thị trấn không tồn tại']);
                    continue;
                }

                if (!empty($hamlet)) {
                    $exist_hamlet = Hamlet::where('name', $hamlet)->where('ward_id', $exist_ward->id)->first();
                    if (!$exist_hamlet) {
                        array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Đường phố/Thôn/Xóm/Tổ không tồn tại']);
                        continue;
                    }
                }

                if ($type == "Cá nhân") {
                    if (empty($id_card || empty($mobile))) {
                        array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                        continue;
                    }
                }

                if ($type == "Tổ chức") {
                    if (empty($tax_code) || empty($invoice_export_address)) {
                        array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                        continue;
                    }

                    if (!empty($deputy_name) || !empty($deputy_role)) {
                        if (empty($deputy_name) || empty($deputy_role)) {
                            array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                            continue;
                        }
                    }

                    if (!empty($contact_name) || !empty($contact_role) || !empty($contact_phones)) {
                        if (empty($contact_name) || empty($contact_role) || empty($contact_phones)) {
                            array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                            continue;
                        }
                    }
                }
            }

            if (empty($name)) {
                if ($current_type == "Tổ chức") {
                    if ($current_supplier && (!empty($contact_name) || !empty($contact_name) || !empty($contact_name))) {
                        if (empty($contact_name) || empty($contact_name) || empty($contact_name)) {
                            array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                            continue;
                        }
                    }
                } else {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                    continue;
                }
            }

            $exist = Supplier::where(function($q) use ($mobile, $id_card, $tax_code, $type) {
                if (!empty($mobile)) $q->where('mobile', $mobile);
                if (!empty($id_card) && $type == "Cá nhân") {
                    $q->orWhere('identity_card_number', $id_card);
                }
                if (!empty($tax_code) && $type == "Tổ chức") {
                    $q->orWhere('tax_code', $tax_code);
                }
            })->first();

            if ($exist) {
                $this->skip_rows++;
                continue;
            }

            if (!empty($name)) {
                $supplier = new Supplier();
                $supplier->type = $this->type[$type];
                $supplier->fullname = $name;
                $supplier->mobile = $mobile;
                $supplier->code = randomString(16);

                $supplier->nation_id = $exist_nation->id;
                $supplier->province_id = $exist_province->id;
                $supplier->district_id = $exist_district->id;
                $supplier->ward_id = $exist_ward->id;
                $supplier->hamlet_id = isset($exist_hamlet) ? $exist_hamlet->id : NULL;
                $supplier->apartment_number = $apartment_number;
                $supplier->account_number = $account_number;
                $supplier->account_name = $account_name;
                $supplier->bank_name = $bank_name;
                $supplier->bank_province_id = isset($exist_bank_province) ? $exist_bank_province->id : NULL;
                $supplier->bank_branch = $bank_branch;
                $supplier->status = 1;

                if ($this->type[$type] == 1) {
                    $supplier->identity_card_number = $identity_card_number;

                    $supplier->tax_code = '';
                    $supplier->fax = '';
                    $supplier->invoice_export_address = '';
                } else if ($this->type[$type] == 2) {
                    $supplier->tax_code = $tax_code;
                    $supplier->fax = $fax;
                    $supplier->invoice_export_address = $invoice_export_address;

                    $supplier->gara_name = '';
                    $supplier->identity_card_number = '';
                    $supplier->email = '';
                }

                $supplier->save();
                $supplier->supplier_groups()->sync([$exist_group->id]);

                $supplier->code = generateSupplierCode($supplier);
                $supplier->save();
                $current_supplier = $supplier;

                $this->import_rows++;

                if ($this->type[$type] == 2) {
                    if (!empty($deputy_name)) {
                        $deputy = new SupplierDeputy();
                        $deputy->name = $deputy_name;
                        $deputy->role = $deputy_role;
                        $deputy->supplier_id = $supplier->id;
                        $deputy->save();
                    }

                    if (!empty($contact_name)) {
                        $contact = new SupplierContact();
                        $contact->fullname = $contact_name;
                        $contact->role = $contact_role;
                        $contact->phones = $contact_phones;
                        $contact->supplier_id = $supplier->id;
                        $contact->save();
                    }
                }
            } else {
                if ($current_supplier && $current_type == "Tổ chức") {
                    if (!empty($contact_name)) {
                        $contact = new SupplierContact();
                        $contact->fullname = $contact_name;
                        $contact->role = $contact_role;
                        $contact->phones = $contact_phones;
                        $contact->supplier_id = $current_supplier->id;
                        $contact->save();
                    }
                }
            }

        }
    }

    public function startRow(): int
    {
        return $this->start_row;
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

    public function getInvalidCount(): int
    {
        return count($this->invalid_rows);
    }

    public function getInvalidRows(): array
    {
        return $this->invalid_rows;
    }
}
