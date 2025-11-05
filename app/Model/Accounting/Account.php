<?php

namespace App\Model\Accounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * @property int $identify_number
 * @property string $name
 * @property int $identify_number_parent
 * @property int $level
 * @property int $type
 * @property int $is_account_follow_dept
 */
class Account extends BaseModel
{
    protected $fillable = [
        'identify_number',
        'name',
        'identify_number_parent',
        'level',
        'type',
        'is_account_follow_dept',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    const TYPES = [
        1 => 'Tài khoản tài sản',
        2 => 'Tài khoản nợ phải trả',
        3 => 'Tài khoản vốn chủ sở hữu',
        4 => 'Tài khoản doanh thu',
        5 => 'Tài khoản chi phí sản xuất, kinh doanh',
        6 => 'Tài khoản chi phí khác',
        7 => 'Tài khoản xác định kết quả kinh doanh'
    ];

    const HOAT_DONG = 1;
    const KHOA = 2;

    const STATUSES = [
        [
            'id' => self::HOAT_DONG,
            'name' => 'Hoạt động',
            'type' => 'success'
        ],
        [
            'id' => self::KHOA,
            'name' => 'Khóa',
            'type' => 'danger'
        ],
    ];

    /**
     * @return HasMany
     */
    public function declareDebtBeginnings()
    {
        return $this->hasMany(DeclareDebtBeginning::class)
            ->select('account_id', 'type_dept', DB::raw('sum(dept_value) as dept_value'))
            ->groupBy('account_id', 'type_dept');
    }

    public function type_account ()
    {
        return $this->belongsTo(TypeAccount::class, 'type', 'id');
    }

    /**
     * @return int
     */
    public function getDebtAttribute()
    {
        $rows = $this->declareDebtBeginnings;
        $debt = 0;
        foreach ($rows as $row) {
            if ($row->type_dept == 1) {
                $debt += $row->dept_value;
            } else {
                $debt -= $row->dept_value;
            }
        }
        return $debt;
    }

    public static function searchByFilter($request)
    {
        $query = Account::query()->with('type_account', 'employee_create', 'employee_update');

        if ($request->identify_number) {
            $query->where('identify_number', 'like', "$request->identify_number%");
        }

        if ($request->name) {
            $query->where('name', 'like', "%$request->name");
        }

        if ($request->level) {
            $query->where('level', $request->level);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }
        if (strlen($request->is_account_follow_dept)) {
            $query->where('is_account_follow_dept', $request->is_account_follow_dept);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }
        if ($request->updated_by) {
            $query->where('updated_by', $request->updated_by);
        }

        $query->orderBy('root')->orderBy('identify_number');

        return $query;
    }

    /**
     * @return array
     */
    public static function getTypeForSelect()
    {
        $types = [];
        foreach (Account::TYPES as $key => $type) {
            $item = [
                'id' => $key,
                'name' => $type
            ];
            array_push($types, $item);
        }
        return $types;
    }

    /**
     * @param $name
     * @return array|int|mixed|string|null
     */
    public static function getTypeByName($name)
    {
        $array_keys = array_keys(self::TYPES);
        $array_values = array_values(self::TYPES);
        return array_combine($array_values, $array_keys)[$name] ?? null;
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getForSelect($is_account_dept = null)
    {
        $query = Account::query()->select('id', DB::raw("CONCAT(identify_number, ' - ', name) as name"),
            'identify_number', 'name as account_name');

        if (strlen($is_account_dept)) {
            $query->where('is_account_follow_dept', $is_account_dept);
        }

        return $query->where('status', 1)->get();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getAccountDeptForSelect()
    {
        return Account::query()->select('id', DB::raw("CONCAT(identify_number, '-', name) as name"))
            ->where('is_account_follow_dept', 1)
            ->where('status', 1)
            ->get();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getAccountDeptNotChildForSelect()
    {
        $accounts = Account::query()->select('id', DB::raw("CONCAT(identify_number, '-', name) as name"), 'level', 'identify_number',
        'identify_number_parent', 'name as account_name')
            ->where('is_account_follow_dept', 1)
            ->where('status', 1)
            ->get();
        $a_lv1 = [];
        $a_lv1_has_lv2 = [];
        $a_lv2 = [];
        $a_lv2_has_lv3 = [];
        $a_lv3 = [];
        foreach ($accounts as $account) {
            if ($account->level == 1) {
                $a_lv1[$account->identify_number] = $account;
            } elseif ($account->level == 2) {
                $a_lv2[$account->identify_number] = $account;
                $a_lv1_has_lv2[] = $account->identify_number_parent;
            } elseif ($account->level == 3) {
                $a_lv3[] = $account;
                $a_lv2_has_lv3[] = $account->identify_number_parent;
            }
        }
        foreach ($a_lv2_has_lv3 as $identify_number) {
            unset($a_lv2[$identify_number]);
        }

        foreach ($a_lv1_has_lv2 as $identify_number) {
            unset($a_lv1[$identify_number]);
        }

        $rows = array_merge($a_lv1, $a_lv2, $a_lv3);

        usort($rows, function ($a, $b) {
            return $a->id > $b->id;
        });
        return $rows;
    }

    /**
     * @return array
     */
    public static function getAccountsForSelect()
    {
        $accounts = self::query()
            ->select('id', DB::raw("CONCAT(identify_number, ' - ', name) as name"), 'level', 'identify_number',
                'identify_number_parent', 'name as account_name')
                ->where('status', 1)
            ->get();
        $a_lv1 = [];
        $a_lv1_has_lv2 = [];
        $a_lv2 = [];
        $a_lv2_has_lv3 = [];
        $a_lv3 = [];
        foreach ($accounts as $account) {
            if ($account->level == 1) {
                $a_lv1[$account->identify_number] = $account;
            } elseif ($account->level == 2) {
                $a_lv2[$account->identify_number] = $account;
                $a_lv1_has_lv2[] = $account->identify_number_parent;
            } elseif ($account->level == 3) {
                $a_lv3[] = $account;
                $a_lv2_has_lv3[] = $account->identify_number_parent;
            }
        }
        foreach ($a_lv2_has_lv3 as $identify_number) {
            unset($a_lv2[$identify_number]);
        }

        foreach ($a_lv1_has_lv2 as $identify_number) {
            unset($a_lv1[$identify_number]);
        }
        $rows = array_merge($a_lv1, $a_lv2, $a_lv3);

        usort($rows, function ($a, $b) {
            return $a->id > $b->id;
        });
        return $rows;
    }

    public function canEdit()
    {
        return true;
    }

    public function canLock()
    {
        return $this->created_by == auth()->user()->id && $this->status == self::HOAT_DONG;
    }

    public function canDelete()
    {
        $obj = Account::query()->find($this->id);

        $isMama = Account::query()->where('identify_number_parent', $obj->identify_number)->first();
        $isUsed = AccountDetail::query()->where('account_id', $this->id)->first();
        return $this->created_by == auth()->user()->id && !$isUsed && !$isMama;
    }

    public function canUnlock()
    {
        return $this->created_by == auth()->user()->id && $this->status == self::KHOA;
    }

    public function createHistories ($version_id, $column, $old_value, $new_value, $action)
    {

        $history = new AccountHistory();
        $history->account_id = $this->id;
        if ($column == 'type') {
            $old_value = $old_value ? self::TYPES[$old_value] : '';
            $new_value = $new_value ? self::TYPES[$new_value] : '';
        }
        if ($column == 'is_account_follow_dept') {
            $old_value = $old_value ? 'Có' : 'Không';
            $new_value = $new_value ? 'Có' : 'Không';
        }
        $history->version_id = $version_id;
        $history->column_name = $column;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->action = $action;
        $history->save();
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $status = array_find_el(self::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            })['name'];
            if($item->level == 1) {
                $fontweight = 'bold';
                $text_align = 'left';
            } else {
                $fontweight = 'normal';
                $text_align = 'center';
            }
            $type = $item->type ? \App\Model\Accounting\Account::TYPES[$item->type] : '';
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; font-weight: '.$fontweight.'; text-align: '.$text_align.'" >' . ($item->identify_number) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; font-weight: '.$fontweight.'" >' . str_replace('&', ' &amp; ', $item->name ) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . str_replace('&', ' &amp; ', $item->level) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: right" >' . str_replace('&', ' &amp; ', $item->identify_number_parent) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $type) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($item->is_account_follow_dept ? 'có' : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $status) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->employee_create ? str_replace('&', ' &amp; ', $item->employee_create->fullname) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->employee_update ? str_replace('&', ' &amp; ', $item->employee_update->fullname) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->updated_at)->format('d/m/Y') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr style="background-color: #0000000d;">
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số tài khoản</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 200px"><b>Tên tài khoản</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Bậc</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Tài khoản mẹ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Loại tài khoản</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Theo dõi công nợ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Trạng thái</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người cập nhật</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày cập nhật</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
