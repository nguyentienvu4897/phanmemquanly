<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use App\Model\Sale\CustomerDeputy;
use App\Model\Sale\CustomerContact;
use App\Model\Sale\CustomerHasBankAccount;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CustomersImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];
    protected $start_row = 2;

    private $customer_type = [
        'Cá nhân' => 1,
        'Tổ chức' => 2
    ];

    public function collection(Collection $rows)
    {
        $current_customer_type = null;
        $current_customer = null;
        foreach ($rows as $index => $row)
        {
            $name = trim($row[0]);
            $customer_type = trim($row[1]);
            if (!empty($customer_type)) $current_customer_type = $customer_type;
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
            $gara_name = trim($row[24]);
            $note = trim($row[25]);

            if (!empty($name)) {
                if (empty($customer_type) || empty($group) || empty($nation) || empty($province) || empty($district) || empty($ward)) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                    continue;
                }

                if (!isset($this->customer_type[$customer_type])) {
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

                if ($customer_type == "Cá nhân") {
                    if (empty($mobile)) {
                        array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                        continue;
                    }
                }

                if ($customer_type == "Tổ chức") {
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
                if ($current_customer_type == "Tổ chức") {
                    if ($current_customer && (!empty($contact_name) || !empty($contact_name) || !empty($contact_name))) {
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

            $exist = Customer::where(function($q) use ($mobile, $id_card, $tax_code, $customer_type) {
                if (!empty($mobile)) {
                    if ($customer_type == "Tổ chức") $q->where('mobile', $mobile);
                    if ($customer_type == "Cá nhân") {
                        foreach(explode(',', $mobile) as $m) {
                            $q->orWhere('mobile', 'regexp', "(^|, |,)".trim($m)."(,|$)");
                        }
                    }
                }
                if (!empty($id_card) && $customer_type == "Cá nhân") {
                    $q->orWhere('identity_card_number', $id_card);
                }
                if (!empty($tax_code) && $customer_type == "Tổ chức") {
                    $q->orWhere('tax_code', $tax_code);
                }
            })->first();

            if ($exist) {
                $this->skip_rows++;
                continue;
            }

            if (!empty($name)) {
                $customer = new Customer();
                $customer->customer_type = $this->customer_type[$customer_type];
                $customer->fullname = $name;
                $customer->mobile = $mobile;
                $customer->code = randomString(16);

                $customer->nation_id = $exist_nation->id;
                $customer->province_id = $exist_province->id;
                $customer->district_id = $exist_district->id;
                $customer->ward_id = $exist_ward->id;
                $customer->hamlet_id = isset($exist_hamlet) ? $exist_hamlet->id : NULL;
                $customer->apartment_number = $apartment_number;
                $customer->account_number = $account_number;
                $customer->account_name = $account_name;
                $customer->bank_name = $bank_name;
                $customer->bank_province_id = isset($exist_bank_province) ? $exist_bank_province->id : NULL;
                $customer->bank_branch = $bank_branch;
                $customer->status = 1;
                $customer->gara_name = $gara_name;
                $customer->note = $note;

                if ($this->customer_type[$customer_type] == 1) {
                    $customer->identity_card_number = $id_card;

                    $customer->tax_code = null;
                    $customer->fax = '';
                    $customer->invoice_export_address = '';
                } else if ($this->customer_type[$customer_type] == 2) {
                    $customer->tax_code = $tax_code;
                    $customer->fax = $fax;
                    $customer->invoice_export_address = $invoice_export_address;

                    $customer->gara_name = '';
                    $customer->identity_card_number = '';
                    $customer->email = '';
                }

                $customer->save();
                $customer->customer_groups()->sync([$exist_group->id]);

                $customer_has_account = new CustomerHasBankAccount();
                $customer_has_account->customer_id = $customer->id;
                $customer_has_account->account_number = $account_number;
                $customer_has_account->account_name = $account_name;
                $customer_has_account->bank_name = $bank_name;
                $customer_has_account->bank_province_id = isset($exist_bank_province) ? $exist_bank_province->id : NULL;
                $customer_has_account->bank_branch = $bank_branch;
                $customer_has_account->save();

                $customer->code = generateCustomerCode($customer);
                $customer->save();
                $current_customer = $customer;

                $this->import_rows++;

                if ($this->customer_type[$customer_type] == 2) {
                    if (!empty($deputy_name)) {
                        $deputy = new CustomerDeputy();
                        $deputy->name = $deputy_name;
                        $deputy->role = $deputy_role;
                        $deputy->customer_id = $customer->id;
                        $deputy->save();
                    }

                    if (!empty($contact_name)) {
                        $contact = new CustomerContact();
                        $contact->fullname = $contact_name;
                        $contact->role = $contact_role;
                        $contact->phones = $contact_phones;
                        $contact->customer_id = $customer->id;
                        $contact->save();
                    }
                }
            } else {
                if ($current_customer && $current_customer_type == "Tổ chức") {
                    if (!empty($contact_name)) {
                        $contact = new CustomerContact();
                        $contact->fullname = $contact_name;
                        $contact->role = $contact_role;
                        $contact->phones = $contact_phones;
                        $contact->customer_id = $current_customer->id;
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
