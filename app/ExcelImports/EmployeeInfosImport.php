<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Common\Major;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\ExcelImports\ImportWithImages;
use DateTime;

class EmployeeInfosImport extends ImportWithImages implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = 0;
    private $invalid_rows = [];
    protected $start_row = 2;

    private $academic_level = [
        'THCS' => 'thcs',
        'THPT' => 'thpt',
        'Trung cấp' => 'trung_cap',
        'Cao đẳng' => 'cao_dang',
        'Đại học' => 'dai_hoc',
        'Cao học' => 'cao_hoc'
    ];

    private $gender = [
        'Nam' => 1,
        'Nữ' => 0,
    ];

    private $marital_status = [
        'Độc thân' => 'doc_than',
        'Kết hôn' => 'ket_hon',
        'Khác' => 'khac',
    ];

    private $phone_payment_by_company = [
        'Có' => 1,
        'Không' => 0,
    ];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row)
        {
            $name = trim($row[0]);
            $email = trim($row[1]);
            $department = trim($row[2]);
            $part = trim($row[3]);
            $academic_level = trim($row[4]);
            $major = trim($row[5]);
            $permanent_residence = trim($row[6]);
            $address = trim($row[7]);
            $telephone = trim($row[8]);
            $birthday = trim($row[9]);
            $id_card = trim($row[10]);
            $grant_date = trim($row[11]);
            $grant_location = trim($row[12]);
            $gender = trim($row[13]);
            $marital_status = trim($row[14]);
            $phone_payment_by_company = trim($row[15]);
            $enter_date = trim($row[16]);
            $tax_code = trim($row[17]);

            if (empty($name) || empty($email) || empty($department) || empty($academic_level) || empty($permanent_residence) || empty($address) || empty($telephone) || empty($birthday) || empty($id_card) || empty($grant_date) || empty($grant_location) || empty($gender) || empty($marital_status) || empty($phone_payment_by_company) || empty($enter_date)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thiếu trường bắt buộc']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            $exist_department = Department::where('name', $department)->first();
            if (!$exist_department) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Phòng ban không tồn tại']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            if (!empty($part)) {
                $exist_part = Part::where('name', $part)->first();
                if (!$exist_part) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Bộ phận không tồn tại']);
                    $this->deleteImagesOnInvalid($index);
                    continue;
                }
            }
            if (!empty($major)) {
                $exist_major = Major::where('name', $major)->first();
                if (!$exist_major) {
                    array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Chuyên ngành không tồn tại']);
                    $this->deleteImagesOnInvalid($index);
                    continue;
                }
            }
            if (!isset($this->academic_level[$academic_level])) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Trình độ học vấn không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isset($this->gender[$gender])) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Giới tính không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isset($this->marital_status[$marital_status])) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Tình trạng hôn nhân không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isset($this->phone_payment_by_company[$phone_payment_by_company])) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Thanh toán điện thoại theo công ty không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if ($this->rows_data[$index]['error_image']) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Hình ảnh không hợp lệ (chỉ hỗ trợ jpg, jpeg, png)']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (count($this->rows_data[$index]['images']) == 0) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Chưa có ảnh đại diện']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isValidDate($birthday)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Ngày sinh không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isValidDate($grant_date)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Ngày cấp CMND không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }
            if (!isValidDate($enter_date)) {
                array_push($this->invalid_rows, ['index' => $index + $this->start_row, 'detail' => 'Ngày vào công ty không hợp lệ']);
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            $exist = EmployeeInfo::where(function($q) use ($email, $telephone, $id_card) {
                $q->where('email', $email);
                if (!empty($telephone)) {
                    $q->orWhere('telephone', $telephone);
                }
                if (!empty($id_card)) {
                    $q->orWhere('id_card', $id_card);
                }
            })->first();

            if ($exist) {
                $this->skip_rows++;
                $this->deleteImagesOnInvalid($index);
                continue;
            }

            $employee_info = new EmployeeInfo();
            $employee_info->fullname = $name;
            $employee_info->code = randomString(16);
            $employee_info->email = $email;
            $employee_info->department_id = $exist_department->id;
            $employee_info->part_id = isset($exist_part) ? $exist_part->id : NULL;
            $employee_info->status = 1;
            $employee_info->academic_level = $this->academic_level[$academic_level];
            $employee_info->major_id = isset($exist_major) ? $exist_major->id : NULL;
            $employee_info->permanent_residence = $permanent_residence;
            $employee_info->address = $address;
            $employee_info->telephone = $telephone;
            $employee_info->birthday = DateTime::createFromFormat('d/m/Y', $birthday);
            $employee_info->id_card = $id_card;
            $employee_info->grant_date = DateTime::createFromFormat('d/m/Y', $grant_date);
            $employee_info->grant_location = $grant_location;
            $employee_info->gender = $this->gender[$gender];
            $employee_info->marital_status = $this->marital_status[$marital_status];
            $employee_info->phone_payment_by_company = $this->phone_payment_by_company[$phone_payment_by_company];
            $employee_info->enter_date = DateTime::createFromFormat('d/m/Y', $enter_date);
            $employee_info->tax_code = $tax_code;
            if (isset($this->rows_data[$index]['images'][0])) $employee_info->image = $this->rows_data[$index]['images'][0];
            $employee_info->save();

            $employee_info->code = "NV.".generateCode(5, $employee_info->id);
            $employee_info->save();

            $this->import_rows++;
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
