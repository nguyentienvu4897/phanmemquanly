<?php

use App\Employee;
use App\Model\Accounting\CustomerDept;
use KubAT\PhpSimple\HtmlDomParser;
use \Carbon\Carbon;

function getYoutubeID($video_url){
	if ($video_url != ''){
		preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $video_url, $match);
		return $match[1];
	}
}
if (!function_exists('truncate_number')) {
    function truncate_number($number, $precision = 2) {
        // Zero causes issues, and no need to truncate
        if (0 == (float)$number) {
            return 0;
        }

        // Are we negative?
        $negative = $number / abs($number);

        // Cast the number to a positive to solve rounding
        $number = abs($number);

        // Calculate precision number for dividing / multiplying
        $precision = pow(10, $precision);

        // Run the math, re-applying the negative value to ensure
        // returns correctly negative / positive
        return floor( $number * $precision ) / $precision * $negative;
    }
}

if (!function_exists('formatCurrency')) {
    function formatCurrency($number, $precision = 0) {
        if (!$number) {
			// if ($precision != 0) return '0.00';
			return 0;
		}
        if ($precision != 0) {
            $result = number_format($number, $precision, '.', ',');
        } else {
            $result = number_format($number, 0, '.', ',');
        }
        $result = preg_replace("/\.0+$/", "", $result);
        $result = preg_replace("/(\.\d*?[1-9]+)0+$/", "$1", $result);

        return preg_replace("/\.$/", "", $result);
        // $num = preg_replace("/\.$/", "", $result);
        // dd($num);
        // if ($precision != 0) {
        //     return floatval(str_replace("/\.$/", '', $result)); // Trả về số thập phân nếu precision > 0
        // } else {
        //     return intval(str_replace("/\.$/", '', $result)); // Trả về số nguyên nếu precision = 0
        // }
    }
}

if (!function_exists('escapeSpecialChar')) {
    function escapeSpecialChar($str) {
        return preg_replace("/([^A_Za-z0-9])/", "\\\\$1", $str);
    }
}

if (!function_exists('generateCode')) {
    function generateCode($length, $value) {
        $value = (string) $value;
        $cur_length = strlen($value);
        if ($length <= $cur_length) return $value;
        return str_repeat("0", $length - $cur_length).$value;
    }
}

if (!function_exists('autoGenerateCode')) {
    function autoGenerateCode($number_zero_default, $prefix, $class)
    {
        $model = new $class;
        $object = $model::query()
            ->where('code', 'like', "$prefix%")
            ->orderBy('id', 'desc')
            ->first();
        $number_current = $object ? intval(trim(str_replace($prefix, '', $object->code))) : 0;
        $number_next = $number_current + 1;
        $number_zero_next = str_repeat('0', ($number_zero_default - strlen($number_next)));
        $after = $number_zero_next. $number_next;
        return $prefix.$after;
    }
}

if (!function_exists('getId')) {
    function getId($obj) {
        return isset($obj['id']) ? $obj['id'] : null;
    }
}

if (!function_exists('checkDiff')) {
    function checkDiff($val1, $val2) {
        if ($val1 == $val2) return false;
        if ($val1 == 0 && $val2 != 0) return true;
        if ($val1 != 0 && $val2 == 0) return true;
        if (!$val1 && !$val2) return false;
        return true;
    }
}

if (!function_exists('genBrandPrefix')) {
    function genBrandPrefix($name) {
        return mb_strtoupper(substr(preg_replace('/\s+/', '', $name), 0, 4), "UTF-8");
    }
}

if (!function_exists('createHolder')) {
    function createHolder($value, $length, $holder = '&nbsp;') {
        $repeat = $length - strlen($value);
        if ($repeat < 0) return $value;
        return $value.str_repeat($holder, $repeat);
    }
}

if (!function_exists('randomString')) {
    function randomString($length = 8) {
        $pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        return substr(str_shuffle(str_repeat($pool, 5)), 0, $length);
    }
}

if (!function_exists('generateQuotationCode')) {
    function generateQuotationCode($employee, $count, $prefix = '') {
        return $prefix.$employee->info->code . '_'. $employee->info->department->code . '_' . date("y") . '_'. generateCode(2, $count);
    }
}

if (!function_exists('generateServiceQuotationCode')) {
    function generateServiceQuotationCode($employee, $count) {
        return 'BGDV_'.$employee->info->code . '_'. $employee->info->department->code . '_' . date("y") . '_'. generateCode(2, $count);
    }
}

if (!function_exists('generateContractCode')) {
    function generateContractCode($count, $code, $post = "", $type = 'contract') {
        if($type == 'contract') {
            $str = '/HĐKT/';
        }else {
            $str = '/HĐDV/';
        }

        return generateCode(2, $count) . '/'. date("y") . $str. Auth::user()->info->company->code .$post .'-' . mb_strtoupper($code, "UTF-8");
    }
}

if (!function_exists('convertNumberToWords')) {
    function convertNumberToWords($number, $includeDecimal = true) {
        $integerPart = (int)$number;

        $words = n2c($integerPart, '');

        if ($includeDecimal && is_float($number)) {
            $decimalPart = (int)($number * 100) % 100;
            $decimalWords = n2c($decimalPart, '');

            // Kết hợp phần nguyên và phần thập phân
            $words .= ' phẩy '.$decimalWords;
        }

        return $words;
        // return n2c($number, '');
//        $hyphen      = ' ';
//        $conjunction = '  ';
//        $separator   = ' ';
//        $negative    = 'âm ';
//        $decimal     = ' phẩy ';
//        $one		 = 'mốt';
//        $ten         = 'lẻ';
//        $dictionary  = array(
//        0                   => 'không',
//        1                   => 'một',
//        2                   => 'hai',
//        3                   => 'ba',
//        4                   => 'bốn',
//        5                   => 'năm',
//        6                   => 'sáu',
//        7                   => 'bảy',
//        8                   => 'tám',
//        9                   => 'chín',
//        10                  => 'mười',
//        11                  => 'mười một',
//        12                  => 'mười hai',
//        13                  => 'mười ba',
//        14                  => 'mười bốn',
//        15                  => 'mười năm',
//        16                  => 'mười sáu',
//        17                  => 'mười bảy',
//        18                  => 'mười tám',
//        19                  => 'mười chín',
//        20                  => 'hai mươi',
//        30                  => 'ba mươi',
//        40                  => 'bốn mươi',
//        50                  => 'năm mươi',
//        60                  => 'sáu mươi',
//        70                  => 'bảy mươi',
//        80                  => 'tám mươi',
//        90                  => 'chín mươi',
//        100                 => 'trăm',
//        1000                => 'nghìn',
//        1000000             => 'triệu',
//        1000000000          => 'tỷ',
//        1000000000000       => 'nghìn tỷ',
//        1000000000000000    => 'nghìn triệu triệu',
//        1000000000000000000 => 'tỷ tỷ'
//        );
//    if (!is_numeric($number)) {
//        return false;
//    }
//    $number = (float) $number;
//
//    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
//        // overflow
//        return '';
//    }
//    if ($number < 0) {
//        return $negative . convertNumberToWords(abs($number));
//    }
//    $string = $fraction = null;
//        if (strpos($number, '.') !== false) {
//        list($number, $fraction) = explode('.', $number);
//    }
//
//    switch (true) {
//    case $number < 21:
//        $string = $dictionary[$number];
//    break;
//    case $number < 100:
//        $tens   = ((int) ($number / 10)) * 10;
//        $units  = $number % 10;
//        $string = $dictionary[$tens];
//        if ($units) {
//            $string .= ( $hyphen . ($units == 1 ? $one : $dictionary[$units]) );
//        }
//    break;
//    case $number < 1000:
//        $hundreds  = $number / 100;
//        $remainder = $number % 100;
//        $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
//        if ($remainder) {
//            $string .= ( $conjunction . ($remainder < 10 ? $ten.$hyphen : null) . convertNumberToWords($remainder) );
//        }
//    break;
//    default:
//        $baseUnit = pow(1000, floor(log($number, 1000)));
//        $numBaseUnits = (int) ($number / $baseUnit);
//        $remainder = $number % $baseUnit;
//        $string = convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
//        if ($remainder) {
//            $string .= $remainder < 100 ? $conjunction : $separator;
//            $string .= convertNumberToWords($remainder);
//        }
//        break;
//    }
//
//    if (null !== $fraction && is_numeric($fraction)) {
//        $string .= $decimal;
//        $words = array();
//        foreach (str_split((string) $fraction) as $number) {
//            $words[] = $dictionary[$number];
//        }
//        $string .= implode(' ', $words);
//    }
//
//    return $string;
    }
}

if (!function_exists('convertNumberToWordsEng')) {
    function convertNumberToWordsEng($number) {
        $hyphen      = '-';
        $conjunction = ' and ';
        $separator   = ', ';
        $negative    = 'negative ';
        $decimal     = ' point ';
        $dictionary  = array(
            0                   => 'zero',
            1                   => 'one',
            2                   => 'two',
            3                   => 'three',
            4                   => 'four',
            5                   => 'five',
            6                   => 'six',
            7                   => 'seven',
            8                   => 'eight',
            9                   => 'nine',
            10                  => 'ten',
            11                  => 'eleven',
            12                  => 'twelve',
            13                  => 'thirteen',
            14                  => 'fourteen',
            15                  => 'fifteen',
            16                  => 'sixteen',
            17                  => 'seventeen',
            18                  => 'eighteen',
            19                  => 'nineteen',
            20                  => 'twenty',
            30                  => 'thirty',
            40                  => 'fourty',
            50                  => 'fifty',
            60                  => 'sixty',
            70                  => 'seventy',
            80                  => 'eighty',
            90                  => 'ninety',
            100                 => 'hundred',
            1000                => 'thousand',
            1000000             => 'million',
            1000000000          => 'billion',
            1000000000000       => 'trillion',
            1000000000000000    => 'quadrillion',
            1000000000000000000 => 'quintillion'
        );

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . convertNumberToWordsEng(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . convertNumberToWordsEng($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = convertNumberToWordsEng($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= convertNumberToWordsEng($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }
}

if (!function_exists('intToNumberRoman')) {
    function intToNumberRoman($integer)
    {
        // Convert the integer into an integer (just to make sure)
        $integer = intval($integer);
        $result = '';

        // Create a lookup array that contains all of the Roman numerals.
        $lookup = array(
            'M' => 1000,
            'CM' => 900,
            'D' => 500,
            'CD' => 400,
            'C' => 100,
            'XC' => 90,
            'L' => 50,
            'XL' => 40,
            'X' => 10,
            'IX' => 9,
            'V' => 5,
            'IV' => 4,
            'I' => 1
        );

        foreach($lookup as $roman => $value){
            // Determine the number of matches
            $matches = intval($integer/$value);

            // Add the same number of characters to the string
            $result .= str_repeat($roman,$matches);

            // Set the integer to be the remainder of the integer and the value
            $integer = $integer % $value;
        }

        // The Roman numeral should be built, return it
        return $result;
    }
}

if (!function_exists('getThumbnail')) {
    function getThumbnail($url) {
        return pathinfo($url, PATHINFO_DIRNAME)."/".pathinfo($url, PATHINFO_FILENAME)."-thumbnail.".pathinfo($url, PATHINFO_EXTENSION);
    }
}

if (!function_exists('getLarge')) {
    function getLarge($url) {
        return pathinfo($url, PATHINFO_DIRNAME)."/".pathinfo($url, PATHINFO_FILENAME)."-large.".pathinfo($url, PATHINFO_EXTENSION);
    }
}

if (!function_exists('getRowIndexFromCoordinates')) {
    function getRowIndexFromCoordinates($coordinate) {
        return (int) preg_replace("/\D/", "", $coordinate);
    }
}

if (!function_exists('isValidDate')) {
    function isValidDate($date, $format = 'd/m/Y') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) == $date;
    }
}

if (!function_exists('array_equal')) {
    function array_equal($a, $b) {
        return (
             is_array($a)
             && is_array($b)
             && count($a) == count($b)
             && array_diff($a, $b) === array_diff($b, $a)
        );
    }
}

if (!function_exists('array_equal_assoc')) {
    function array_equal_assoc($a, $b) {
        if(count($a) != count($b)) {
            return false;
        }
        for ($i = 0; $i < count($a); $i ++) {
            if (array_diff_assoc($a[$i], $b[$i]) !== array_diff_assoc($b[$i], $a[$i])) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('convertVNToLatin')) {
    function convertVNToLatin($str) {
        $map = [
            'a' => "/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/",
            'e' => "/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/",
            'i' => "/(ì|í|ị|ỉ|ĩ)/",
            'o' => "/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/",
            'u' => "/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/",
            'y' => "/(ỳ|ý|ỵ|ỷ|ỹ)/",
            'd' => "/(đ)/",
            'A' => "/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/",
            'E' => "/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/",
            'I' => "/(Ì|Í|Ị|Ỉ|Ĩ)/",
            'O' => "/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/",
            'U' => "/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/",
            'Y' => "/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/",
            'D' => "/(Đ)/"
        ];
        foreach ($map as $key => $value) {
            $str = preg_replace($value, $key, $str);
        }
        return $str;
    }
}

if (!function_exists('getPlaceCode')) {
    function getPlaceCode($place) {
        $place = convertVNToLatin($place);
        $place = strtoupper($place);
        $list = explode(" ", $place);
        if (count($list) == 1) {
            return substr($list[0], 0, 3);
        } else {
            return substr($list[0], 0, 1).substr($list[1], 0, 2);
        }
    }
}

if (!function_exists('generateCustomerCode')) {
    function generateCustomerCode($customer) {
        $prefix = $customer->province->license_plate.
                getPlaceCode($customer->province->name).
                getPlaceCode($customer->district->name).
                getPlaceCode($customer->ward->name).
                '-';
        $exists = App\Model\Sale\Customer::where('code', 'like', $prefix.'%')->get();
        $max = 0;
        foreach($exists as $customer) {
            $index = (int) str_replace($prefix, '', $customer->code);
            if ($index > $max) $max = $index;
        }
        return $prefix.($max + 1);
    }
}

if (!function_exists('generateSupplierCode')) {
    function generateSupplierCode($supplier) {
        if ($supplier->type == App\Model\Sale\Supplier::NUOC_NGOAI) {
            $prefix = "NN-".$supplier->short_name."-";
        } else {
            $prefix = $supplier->province->license_plate.
                getPlaceCode($supplier->province->name).
                getPlaceCode($supplier->district->name).
                getPlaceCode($supplier->ward->name).
                '-';
        }
        $exist = App\Model\Sale\Supplier::where('code', 'like', $prefix.'%')->count();
        return $prefix.($exist + 1);
    }
}

if (!function_exists('generateReceiptCode')) {
    function generateReceiptCode($contract_id) {
        $contract = App\Contract::findOrFail($contract_id);
        $count = App\Model\Accounting\Receipt::where('contract_id', $contract_id)->count();
        return $contract->code."-PAY_".generateCode(2, $count + 1);
    }
}

if (!function_exists('generatePaymentRequestCode')) {
    function generatePaymentRequestCode($contract_id) {
        $contract = App\Contract::findOrFail($contract_id);
        $count = App\Model\Accounting\PaymentRequest::where('contract_id', $contract_id)->count();
        return $contract->code."-PAY_REQ_".generateCode(2, $count + 1);
    }
}

if (!function_exists('generateServiceContractPaymentRequestCode')) {
    function generateServiceContractPaymentRequestCode($contract_id) {
        $contract = \App\Model\Sale\ServiceContract::findOrFail($contract_id);
        $count = \App\Model\Accounting\ServiceContractPaymentRequest::where('service_contract_id', $contract_id)->count();
        return $contract->code."-PAY_REQ_".generateCode(2, $count + 1);
    }
}

if (!function_exists('excelSafe')) {
    function excelSafe($str, $allowed_tags = "<br>", $replace_quot = true, $replace_apos = true) {
        $result = preg_replace("/<\/*\s*br\s*\/*>/", "<br>", $str);
        $result = strip_tags($result, $allowed_tags);
        $result = html_entity_decode($result);
        $result = preg_replace("/\&/", '&amp;', $result);
        $result = preg_replace("/\<(?!br)/", '&lt;', $result);
        $result = preg_replace("/(?<!br)\>/", '&gt;', $result);
        if ($replace_quot)
            $result = preg_replace("/\"/", '&quot;', $result);
        if ($replace_apos)
            $result = preg_replace("/\'/", '&apos;', $result);
        return $result;
    }
}

if (!function_exists('parseHTMLForExcel')) {
    function parseHTMLForExcel($content) {
        $content = preg_replace('/<\/?br\s*\/?>/', '<br>', $content);
        $content = strip_tags($content, "<br><u><i><em><b><strong>");
        $content = html_entity_decode($content);
        $html = HtmlDomParser::str_get_html($content);
        $root = $html->nodes;
        $richText = new \PhpOffice\PhpSpreadsheet\RichText\RichText();
        $run = null;
        foreach ($html->nodes as $node) {
            if ($node->tag == 'root') continue;
            if ($node->tag == 'br') {
                $richText->createText("\r\n");
                $run = null;
                continue;
            }
            if ($run == null) {
                $run = $richText->createTextRun('');
                $run->getFont()->setName('Times New Roman');
                $run->getFont()->setSize(8);
            }
            if ($node->tag == 'u') $run->getFont()->setUnderline(true);
            else if ($node->tag == 'i' || $node->tag == 'em') $run->getFont()->setItalic(true);
            else if ($node->tag == 'b' || $node->tag == 'strong') $run->getFont()->setBold(true);
            else if ($node->tag == 'text') {
                $run->setText($node->innertext);
                $run = null;
            }
        }
        return $richText;
    }
}

if (!function_exists('messageFromNotification')) {
    function messageFromNotification($notification) {
        $message = [
            'id' => $notification->id,
            'url' => $notification->url,
            'content' => $notification->content,
            'sender_name' => $notification->sender->fullname,
            'sender_avatar' => $notification->sender->avatar,
            'status' => 0,
            'created_at' => $notification->created_at
        ];
        return json_encode($message);
    }
}

if (!function_exists('safeImage')) {
    function safeImage($path) {
        if (file_exists(public_path($path))) return public_path($path);
        return public_path('/images/transparent.png');
    }
}

if (!function_exists('withInfo')) {
    function withInfo($department = false) {
        return function($q) use ($department) {
            $q->with([
                'info' => function($q1) use ($department) {
                    $q1->select(['employee_infos.id', 'employee_infos.fullname', 'employee_infos.department_id', 'employee_infos.company_id', 'employee_infos.telephone', 'employee_infos.code', 'employee_infos.email']);
                    if ($department) {
                        $q1->with([
                            'department' => function($q2) {
                                $q2->select(['departments.id', 'departments.name', 'departments.code']);
                            },
                            'company' => function ($q3) {
                                $q3->select(['companies.id', 'companies.name', 'companies.header']);
                            }
                        ]);
                    }
                }
            ])->select(['employees.id', 'employees.email', 'employees.employee_info_id', 'employees.limit_export_debt']);
        };
    }
}

if (!function_exists('saveFile')) {
    function saveFile($file, $folder) {
        $folderDir = "public/uploads/$folder/";
        $destinationPath = base_path() . '/' . $folderDir;
        $attachment = '';
        if ($file->isValid()) {
            // make destination file name
            $filename = $file->getClientOriginalName();
            $name = Str::slug(str_replace("/", "", $filename));
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $destinationFileName = $name.'-'.time().'-'.randomString(4);
            $destinationFile = $destinationFileName.'.'.$extension;
            $file->move($destinationPath, $destinationFile);
            $attachment = "/uploads/$folder/".$destinationFile;
            return $attachment;
        }
        return false;
    }
}

if (!function_exists('addDay')) {
    function addDay($date) {
        $day = new \Carbon\Carbon($date);
        $day->addDay();
        return $day;
    }
}

if (!function_exists('subDay')) {
    function subDay($date) {
        $day = new \Carbon\Carbon($date);
        $day->subDay();
        return $day;
    }
}

if (!function_exists('addDays')) {
    function addDays($date, $day) {
        $result = new \Carbon\Carbon($date);
        $result->addDays($day);
        return $result;
    }
}

if (!function_exists('array_find_index')) {
    function array_find_index($arr, $func) {
        for ($i = 0; $i < count($arr); $i++) {
            if ($func($arr[$i])) return $i;
        }
        return -1;
    }
}

if (!function_exists('array_find_el')) {
    function array_find_el($arr, $func) {
        $index = array_find_index($arr, $func);
        if ($index != -1) return $arr[$index];
        return null;
    }
}

if (!function_exists('withUnits')) {
    function withUnits() {
        return function($q) {
            $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                ->orderBy('product_units.is_base', 'DESC')
                ->orderBy('product_units.unit_coefficient', 'ASC')
                ->select(['product_units.*', 'units.name', 'units.english_name']);
        };
    }
}

if (!function_exists('parseDate')) {
    function parseDate($date, $format = "d/m/Y") {
        if (!$date) return '';
        return Carbon::parse($date)->format($format);
    }
}

if (!function_exists('calculateTime')) {
    function calculateTime($minutes) {
        if (!$minutes) return 'Vài giây';
        $days = floor($minutes / 1440);
        $minutes -= $days * 1440;
        $hours = floor($minutes / 60);
        $minutes -= $hours * 60;
        $result = '';
        if ($days) $result = $result.$days." ngày ";
        if ($hours) $result = $result.$hours." giờ ";
        if ($minutes) $result = $result.$minutes." phút ";
        return $result;
    }
}


if (!function_exists('diffInTime')) {
    function diffInTime($from, $to) {
        if (!$from || !$to) return '';
        $from = Carbon::parse($from);
        $to = Carbon::parse($to);
        $diff = $to->diffInMinutes($from);
        return calculateTime($diff);
    }
}

if (!function_exists('getWarehouseType')) {
    function getWarehouseType($detail) {
        if ($detail->data_type == 'export') {
            return \App\Model\Warehouse\WarehouseExportRequest::TYPES[$detail->type];
        } else {
            return \App\Model\Warehouse\WarehouseImportRequest::TYPES[$detail->type];
        }
    }
}

if (!function_exists('getTransitionType')) {
    function getTransitionType($type) {
        if (!$type) return '';
        return \App\Model\Warehouse\ProductExportRequest::TRANSITION_TYPES[$type];
    }
}


if (!function_exists('saveImage')) {
    function saveImage($file, $folder, $width, $height, $force = false) {
        $folderDir = "public/uploads/$folder/";
        $destinationPath = base_path() . '/' . $folderDir;
        $result = '';
        if ($file->isValid()) {
            // make destination file name
            $filename = $file->getClientOriginalName();
            $name = Str::slug($filename);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $destinationFileName = time().$name.randomString(3);
            $destinationFile = $destinationFileName.'.'.$extension;
            $file->move($destinationPath, $destinationFile);
            $image = Image::make($destinationPath.$destinationFile);
            $image->resize($width, $height, function ($constraint) use ($force) {
                if (!$force) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                }
            })->save($destinationPath.$destinationFile);
            $result = "/uploads/$folder/".$destinationFile;
            return $result;
        }
        return false;
    }
}

if (!function_exists('convertToRoman')) {
    function convertToRoman($num) {
        $roman = [
            "M" => 1000,
            "CM" => 900,
            "D" => 500,
            "CD" => 400,
            "C" => 100,
            "XC" => 90,
            "L" => 50,
            "XL" => 40,
            "X" => 10,
            "IX" => 9,
            "V" => 5,
            "IV" => 4,
            "I" => 1
        ];
        $str = '';

        foreach($roman as $i => $val) {
            $q = floor($num / $val);
            $num -= $q * $val;
            $str .= str_repeat($i, $q);
        }

        return $str;
    }
}

if (!function_exists('setDefault')) {
    function setDefault($obj, $field, $default = null) {
        return $obj[$field] ?? $default;
    }
}
if (!function_exists('getVersions')) {
    function getVersions($id, $class) {
        return \App\Model\Common\Version::where('model_id', $id)->where('model_type', $class)
            ->select(['id', 'created_at as time', 'model_id', 'created_by'])
            ->with([
                'histories',
                'user' => function($q) {
                    $q->with([
                        'info' => function($q1) {
                            $q1->select(['id', 'fullname', 'image']);
                        }
                    ])->select(['id', 'employee_info_id', 'image']);
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();
    }
}

if (!function_exists('getStatus')) {
    function getStatus($status, $statuses) {
        $obj = array_find_el($statuses, function($el) use ($status) {
            return $el['id'] == $status;
        });
        if (!$obj) return '';
        return '<span class="badge badge-'.$obj['type'].' status-span">'.$obj['name'].'</span>';
    }
}



function clearNull($template) {
    $template = preg_replace("/\{\{.*?\}\}/", "", $template);
    return $template;
}

function fillReport($template, $data) {
    foreach ($data as $key => $value) {
        $template = preg_replace("/\{\{".$key."\}\}/", $value, $template);
    }

    return clearNull($template);
}

function fillDocxReport($template, $data) {
    foreach ($data as $key => $value) {
        $template->setValue($key, $value != null ? preg_replace('/\\\s/', '<w:t xml:space="preserve"> </w:t>', $value) : "");
    }
}

function successResponse($message = "", $data = [], $other_data = []) {
    return response()->json(array_merge([
        'success' => true,
        'message' => $message ?: "Thao tác thành công",
        'data' => $data
    ], $other_data));
}

function errorResponse($message = "", $errors = null) {
    return response()->json([
        'success' => false,
        'message' => $message ?: "Thao tác thất bại",
        'errors' => $errors
    ]);
}

if (!function_exists('floatValue')) {
    function floatValue($val){
        return floatval(str_replace(",","",$val));
    }
}

if (!function_exists('ordinal')) {
    function ordinal($number) {
        $ends = array('th','st','nd','rd','th','th','th','th','th','th');
        if ((($number % 100) >= 11) && (($number%100) <= 13))
            return $number. 'th';
        else
            return $number. $ends[$number % 10];
    }
}

if (!function_exists('capitalizeFirstLetters')) {
    function capitalizeFirstLetters($string) {
        // Chuyển chuỗi thành chữ thường toàn bộ
        $lowercaseString = mb_strtolower($string);
        // Tách chuỗi thành từng từ
        $words = explode(' ', $lowercaseString);
        // Viết hoa chữ cái đầu cho mỗi từ và giữ nguyên phần còn lại
        $formattedWords = array_map(function($word) {
            return mb_strtoupper(mb_substr($word, 0, 1)) . mb_substr($word, 1);
        }, $words);
        // Gộp lại thành chuỗi
        return implode(' ', $formattedWords);
    }
}


