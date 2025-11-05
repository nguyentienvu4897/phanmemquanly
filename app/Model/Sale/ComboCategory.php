<?php

namespace App\Model\Sale;
use App\BaseModel;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Product;
use App\Model\Product\ProductModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerHasGroup;
use App\Employee;
use Auth;
use \Carbon\Carbon;
use App\Model\Product\Unit;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\ComboCampaignGroup;

class ComboCategory extends BaseModel
{
    public CONST TOAN_BO = 1;
    public CONST MOT_PHAN = 2;
    public CONST NEW_COMBO_ID_FROM = 1;

    public function companies () {
        return $this->belongsToMany('App\Model\Common\Company', 'App\Model\Sale\ComboCategoryHasCompany', 'combo_category_id', 'company_id');
    }

    public function departments () {
        return $this->belongsToMany('App\Model\Common\Department', 'App\Model\Sale\ComboCategoryHasDepartment', 'combo_category_id', 'department_id');
    }

    public function combo_campaigns () {
        return $this->hasMany('App\Model\Sale\ComboCampaign','combo_category_id','id');
    }

    public function customer_groups () {
        return $this->belongsToMany('App\Model\Sale\CustomerGroup', 'App\Model\Sale\ComboCategoryHasCustomerGroup', 'combo_category_id', 'customer_group_id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'companies' => function($q) {
                    $q->select(['companies.id']);
                },
                'departments' => function($q) {
                    $q->select(['departments.id']);
                },
                'customer_groups' => function($q) {
                    $q->select(['customer_groups.id']);
                }
            ])
            ->firstOrFail();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'companies' => function($q) {
                    $q->select(['companies.id']);
                },
                'departments' => function($q) {
                    $q->select(['departments.id']);
                },
                'customer_groups' => function($q) {
                    $q->select(['customer_groups.id']);
                }
            ])
            ->firstOrFail();
    }

    public static function getDataForUse($id) {
        $data = self::where('id', $id)
                    ->with([
                        'companies' => function($q) {
                            $q->select(['companies.id']);
                        },
                        'departments' => function($q) {
                            $q->select(['departments.id']);
                        },
                        'customer_groups' => function($q) {
                            $q->select(['customer_groups.id']);
                        }
                    ])
                    ->firstOrFail();
        $data_combo_campaigns = [];
        $combo_campaigns = ComboCampaign::where('type', '!=', '2')->where('combo_category_id', $id)->get();
        foreach($combo_campaigns as $combo_campaign) {
            array_push($data_combo_campaigns, ComboCampaign::getDataForUse($combo_campaign->id));
        }
        $data['combo_campaigns'] = $data_combo_campaigns;

        $data_gifts = [];
        $gifts = ComboCampaign::where('type', '=', '2')->where('combo_category_id', $id)->get();
        foreach($gifts as $gift) {
            $item = ComboCampaign::getDataForUse($gift->id);
            $group_ids = ComboCampaignGroup::where('parent_id', $gift->id)->pluck('combo_campaign_id')->toArray();
            $group_texts = implode(', ', ComboCampaign::whereIn('id', $group_ids)->pluck('code')->toArray());
            $item['group_ids'] = $group_ids;
            $item['group_texts'] = $group_texts;
            array_push($data_gifts, $item);
        }
        $data['gifts'] = $data_gifts;
        return $data;
    }

    public function canEdit() {
        if ($this->approved) return false;
        // $exist_export = ProductExportRequestDetail::where('combo_campaign_id', $this->id)->first();
        // if ($exist_export) return false;
        return Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canExtend() {
        return Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canChangeStatus() {
        return $this->approved && Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canView() {
        return true;
    }

    public static function getListDataForUse($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);
        $combo_campaigns = ComboCampaign::join('combo_categories', 'combo_categories.id', 'combo_campaigns.combo_category_id')
                                        ->join('combo_campaign_products', 'combo_campaign_products.parent_id', 'combo_campaigns.id')
                                        ->where('combo_categories.is_old_campaign', '=', 0);

        if ($request->type == 'active') {
            $from_date = !empty($request->from_date) ? Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d') : date('Y-m-d');
            $to_date = !empty($request->to_date) ? Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') : date('Y-m-d');
            $combo_campaigns = $combo_campaigns->where('combo_categories.approved', true)
                                                ->where('combo_categories.status', 1)
                                                ->where('combo_categories.from_date', '<=', $from_date)
                                                ->where('combo_categories.to_date', '>=', $to_date);

        }

        if(!empty($request->name)) {
            $combo_campaigns = $combo_campaigns->where('combo_categories.name', 'like', '%'.$request->name.'%');
        }
        if(!empty($request->product_name)) {
            $combo_campaigns = $combo_campaigns->where('combo_campaign_products.product_name', 'like', '%'.$request->product_name.'%');
        }
        if(!empty($request->product_code)) {
            $combo_campaigns = $combo_campaigns->where('combo_campaign_products.code', 'like', '%'.$request->product_code.'%');
        }
        if(!empty($request->product_model)) {
            $combo_campaigns = $combo_campaigns->where('combo_campaign_products.model_name', 'like', '%'.$request->product_model.'%');
        }
        if(!empty($request->firm_contract_id)) {
            $product_ids = FirmContractTabProduct::query()
                ->where('root_firm_contract_id', $request->firm_contract_id)
                ->pluck('product_id')
                ->toArray();
            $combo_campaigns = $combo_campaigns->whereIn('combo_campaign_products.product_id', $product_ids);
        }
        $combo_category_ids = $combo_campaigns->pluck('combo_category_id')->toArray();
        $result = $result->whereIn('id', $combo_category_ids);
        return $result->get();
    }

    public static function checkActive($id, $customer_id, $employee_id) {
        $combo = self::findOrFail($id);
        if (!$combo->approved || $combo->status != 1 || $combo->from_date > date('Y-m-d') || $combo->to_date < date('Y-m-d')) return false;
        if ($combo->customers == self::MOT_PHAN) {
            $customer_groups = CustomerHasGroup::where('customer_id', $customer_id)->pluck('customer_group_id')->toArray();
            $exist = ComboCategoryHasCustomerGroup::where('combo_category_id', $combo->id)
                ->whereIn('customer_group_id', $customer_groups)
                ->first();
            if (!$exist) return false;
        }
        if ($combo->scope == self::MOT_PHAN) {
            $employee = Employee::findOrFail($employee_id);
            $company_id = $employee->info->company_id;
            $exist = ComboCategoryHasCompany::where('combo_category_id', $combo->id)
                ->where('company_id', $company_id)
                ->first();
            if (!$exist) return false;
        }
        if ($combo->sellers == self::MOT_PHAN) {
            $employee = Employee::findOrFail($employee_id);
            $department_id = $employee->info->department_id;
            $exist = ComboCategoryHasDepartment::where('combo_category_id', $combo->id)
                ->where('department_id', $department_id)
                ->first();
            if (!$exist) return false;
        }
        return true;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);
        $result = $result->where('id', '>=', self::NEW_COMBO_ID_FROM);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if ($request->approved === '0' || !empty($request->approved)) {
            $result = $result->where('approved', $request->approved);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }


    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['MA_CHUONG_TRINH']= $this->code;
        $result['TEN_CHUONG_TRINH']= $this->name;
        $result['TU_NGAY']= Carbon::parse($this->from_date)->format("d/m/Y");;
        $result['DEN_NGAY']= Carbon::parse($this->to_date)->format("d/m/Y");;
        $result['TRANG_THAI']= $this->status == 1 ? 'Kích hoạt' : 'Chưa áp dụng';
        $result['NGUOI_TAO']= $this->employee_create->fullname;
        $result['GHI_CHU']= $this->note;
        $result['NGUOI_LAP']= $this->employee_create->fullname;
        $result['CHI_TIET'] = $this->combo_campaign_print;
        return $result;
    }

    public function getPrintDataNewAttribute($value)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['MA_CHUONG_TRINH']= $this->code;
        $result['TEN_CHUONG_TRINH']= $this->name;
        $result['TU_NGAY']= Carbon::parse($this->from_date)->format("d/m/Y");;
        $result['DEN_NGAY']= Carbon::parse($this->to_date)->format("d/m/Y");;
        $result['TRANG_THAI']= $this->status == 1 ? 'Kích hoạt' : 'Chưa áp dụng';
        $result['NGUOI_TAO']= $this->employee_create->fullname;
        $result['GHI_CHU']= $this->note;
        $result['NGUOI_LAP']= $this->employee_create->fullname;
        $result['CHI_TIET'] = $this->combo_campaign_print_new;
        return $result;
    }

    public function getComboCampaignPrintNewAttribute($value) {
        $combo_campaigns = $this->combo_campaigns()->where('status',1)->get();
        $result = '';
        $data = '';
        $list_campaigns = [];
        $gifts = [];
        foreach ($combo_campaigns as $index => $combo_campaign) {
            $isParent = ComboCampaignGroup::where('parent_id', $combo_campaign->id)->first() ? true : false;
            if($isParent) {
                array_push($gifts, $combo_campaign);
            } else {
                array_push($list_campaigns, $combo_campaign);
            }
        }
        $header = '
            <td style="text-align: center"><b>Tên/mã KM</b></td>
            <td style="text-align: center"><b>Sản phẩm</b></td>
            <td style="text-align: center"><b>ĐVT</b></td>
            <td style="text-align: center"><b>Khuyến mãi</b></td>
        ';
        $colNumber = 3;


        foreach($gifts as $gift) {
            $header = $header.'<td style="text-align: center"><b>'.$gift->name.'</b></td>';
            $colNumber++;
            $index_c_has_gift = -1;
            $rowSpanGift = 0;
            $has_not_gift = [];
            foreach($list_campaigns as $index_c => $campaign) {
                $check = ComboCampaignGroup::where('parent_id', $gift->id)->where('combo_campaign_id', $campaign->id)->first();
                if($check) {
                    $rowSpanGift += count($campaign->products);
                    if($index_c_has_gift < 0) $index_c_has_gift = $index_c;
                } else {
                    array_push($has_not_gift, $index_c);
                }
            }
            $gift->index_g = $index_c_has_gift;
            $gift->rowspan = $rowSpanGift;
            $gift->has_not_gift = $has_not_gift;
        }

        foreach($list_campaigns as $index_c => $campaign) {
            $products = ComboCampaign::getDataForShow($campaign->id)->products;
            $rowSpan = count($products);
            foreach($products as $index_p => $product) {
                $d_td = '<tr>';
                if($index_p == 0) {
                    $d_td = $d_td . '<td rowspan="'. $rowSpan .'">'. $campaign->name.'<br>'.'<b>Mã:</b> '.$campaign->code.'</td>';
                    $d_td = $d_td . '<td>'. $product->product_name.'<br>'.'<b>Mã hàng: </b>'.$product->code.'</td>';
                    if($campaign->type == '1') {
                        $d_td = $d_td . '<td>'.$product->buy_qty.' '.$product->unit_name.'</td>';
                    } else {
                        $d_td = $d_td . '<td>'. $product->unit_name.'</td>';
                    }
                    $d_td = $d_td . '<td rowspan="'. $rowSpan .'">'. $campaign->list_khuyen_mai.'</td>';
                    // Check has gifts
                    foreach($gifts as $gift) {
                        if($index_c == $gift->index_g) {
                            $d_td = $d_td . '<td rowspan="'. $gift->rowspan .'">'. $gift->list_khuyen_mai.'</td>';
                        } else if(in_array($index_c, $gift->has_not_gift)) {
                            $d_td = $d_td . '<td rowspan="'. $rowSpan .'">'.''.'</td>';
                        }
                    }
                } else {
                    $d_td = $d_td . '<td>'. $product->product_name.'<br>'.'<b>Mã hàng: </b>'.$product->code.'</td>';
                    if($campaign->type == '1') {
                        $d_td = $d_td . '<td>'.$product->buy_qty.' '.$product->unit_name.'</td>';
                    } else {
                        $d_td = $d_td . '<td>'. $product->unit_name.'</td>';
                    }
                }
                $d_td = $d_td.'</tr>';
                $data = $data.$d_td;
            }
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>'.
                $header
                .'</tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;
    }

    public function getComboCampaignPrintAttribute($value)
    {
        $combo_campaigns = $this->combo_campaigns()->where('status',1)->get();
        $result = '';
        foreach ($combo_campaigns as $index => $combo_campaign) {
            $result = $result.'<h4>'.($index + 1).'. Mã khuyến mại: '.$combo_campaign->name.'('.$combo_campaign->code.')</h4>';
            $result = $result.'<p>Danh sách hàng áp dụng</p>';
            $result = $result.$combo_campaign->product_table;
            $result = $result.'<p>Các mốc khuyến mại</p>';
            $result = $result.$combo_campaign->khuyen_mai_table;
        }
        return $result;
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])
            ->orderBy('name')
            ->get();
    }
}
