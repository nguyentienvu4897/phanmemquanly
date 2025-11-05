<?php

namespace App\Model\Sale;
use App\BaseModel;
use App\Product;
use App\Model\Product\ProductModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerHasGroup;
use App\Employee;
use Auth;
use \Carbon\Carbon;

class PromoCampaign extends BaseModel
{
    public CONST TOAN_BO = 1;
    public CONST MOT_PHAN = 2;

    public function products() {
        return $this->hasMany('App\Model\Sale\PromoCampaignProduct', 'parent_id', 'id');
    }

    public function companies () {
        return $this->belongsToMany('App\Model\Common\Company', 'App\Model\Sale\PromoCampaignHasCompany', 'promo_campaign_id', 'company_id');
    }

    public function departments () {
        return $this->belongsToMany('App\Model\Common\Department', 'App\Model\Sale\PromoCampaignHasDepartment', 'promo_campaign_id', 'department_id');
    }

    public function customer_groups () {
        return $this->belongsToMany('App\Model\Sale\CustomerGroup', 'App\Model\Sale\PromoCampaignHasCustomerGroup', 'promo_campaign_id', 'customer_group_id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'checkpoints' => function($q1) {
                            $q1->with([
                                'groups' => function($q2) {
                                    $q2->with([
                                        'options' => function($q3) {
                                            $q3->with([
                                                'units' => withUnits(),
                                            ]);
                                        }
                                    ]);
                                }
                            ]);
                        },
                        'units' => withUnits(),
                    ]);
                },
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
                'products' => function($q) {
                    $q->with([
                        'checkpoints' => function($q1) {
                            $q1->with([
                                'groups' => function($q2) {
                                    $q2->with([
                                        'options'
                                    ]);
                                }
                            ]);
                        },
                    ]);
                }
            ])
            ->firstOrFail();
    }

    public static function getDataForUse($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'checkpoints' => function($q1) {
                            $q1->with([
                                'groups' => function($q2) {
                                    $q2->with([
                                        'options' => function($q3) {
                                            $q3->with([
                                                'product' => function($q4) {
                                                    $q4->with([
                                                        'brand' => function($q5) {
                                                            $q5->select(['id', 'name']);
                                                        },
                                                        'origin' => function($q5) {
                                                            $q5->select(['id', 'name']);
                                                        },
                                                    ])->select(['id', 'brand_id', 'origin_id', 'avatar']);
                                                },
                                            ])->select(['*', 'id as promo_option_id']);
                                        }
                                    ])->select(['*', 'id as promo_group_id']);
                                }
                            ]);
                        },
                    ]);
                }
            ])
            ->firstOrFail();
    }

    public function syncProducts($products) {
        foreach($this->products as $p) {
            $p->selfRemove();
        }
        foreach($products as $pro) {
            $product = Product::where('id', $pro['product_id'])->select(['id', 'name', 'model_id', 'code'])->firstOrFail();
            $model = ProductModel::where('id', $product->model_id)->select(['id', 'name'])->firstOrFail();
            $p = new PromoCampaignProduct();
            $p->parent_id = $this->id;
            $p->product_id = $pro['product_id'];
            $p->product_name = $product->name;
            $p->model_id = $product->model_id;
            $p->model_name = $model->name;
            $p->code = $product->code;
            $p->save();
            $p->syncCheckpoints($pro['checkpoints']);
        }
    }

    public function canEdit() {
        if ($this->approved) return false;
        $exist_export = ProductExportRequestDetail::where('promo_campaign_id', $this->id)->first();
        if ($exist_export) return false;
        return Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canView() {
        return true;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'products' => function($q) {
                $q->with([
                    'checkpoints' => function($q1) {
                        $q1->with([
                            'groups' => function($q2) {
                                $q2->with([
                                    'options'
                                ]);
                            }
                        ]);
                    },
                ]);
            },
            'employee_create' => withInfo(),
        ]);

        if ($request->type == 'active') {
            $result = $result->where('approved', true)->where('status', 1)->where('from_date', '<=', date('Y-m-d'))->where('to_date', '>=', date('Y-m-d'));
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product_id)) {
            $ids = PromoCampaignProduct::where('product_id', $request->product_id)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function checkActive($id, $customer_id, $employee_id) {
        $object = self::findOrFail($id);
        if (!$object->approved || $object->status != 1 || $object->from_date > date('Y-m-d') || $object->to_date < date('Y-m-d')) return false;
        if ($object->customers == self::MOT_PHAN) {
            $customer_groups = CustomerHasGroup::where('customer_id', $customer_id)->pluck('customer_group_id')->toArray();
            $exist = PromoCampaignHasCustomerGroup::where('promo_campaign_id', $object->id)
                ->whereIn('customer_group_id', $customer_groups)
                ->first();
            if (!$exist) return false;
        }
        if ($object->scope == self::MOT_PHAN) {
            $employee = Employee::findOrFail($employee_id);
            $company_id = $employee->info->company_id;
            $exist = PromoCampaignHasCompany::where('promo_campaign_id', $object->id)
                ->where('company_id', $company_id)
                ->first();
            if (!$exist) return false;
        }
        if ($object->sellers == self::MOT_PHAN) {
            $employee = Employee::findOrFail($employee_id);
            $department_id = $employee->info->department_id;
            $exist = PromoCampaignHasDepartment::where('promo_campaign_id', $object->id)
                ->where('department_id', $department_id)
                ->first();
            if (!$exist) return false;
        }
        return true;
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
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute($value)
    {
        $data = '';
        $products = self::getDataForShow($this->id)->products;
        foreach ($products as $indexProduct => $product) {
            $rowspan = count($product->checkpoints);
            foreach ($product->checkpoints as $indexCheckpoint => $checkpoint) {
                $data = $data.'<tr>';
                if($indexCheckpoint == 0) {
                    $data = $data.'<td style="text-align: center" rowspan="'.$rowspan.'">'.($indexProduct + 1).'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'"><div>'.$product->product_name.'</div><b>Model</b> '.$product->model_name.'<br><b>Mã hàng: </b> '.$product->code.'</td>';
                }
                $data = $data.'<td style="text-align: center">'.formatCurrency($checkpoint->qty).'</td>';
                $data = $data.'<td style="text-align: center">'.$checkpoint->unit_name.'</td>';
                $checkpointData = '<td style="text-align: center; min-width: 400px">';
                foreach ($checkpoint->groups as $indexGroup => $group) {
                    $checkpointData = $checkpointData.'<div class="border mb-2 promo-group p-2">';
                    foreach ($group->options as $indexOption => $option) {
                        $checkpointData = $checkpointData.'<div class="d-flex promo-group-item m-1 align-items-center">';
                        if($indexOption == 0) {
                            $checkpointData = $checkpointData.'<span>Nhận: </span>';
                        } else {
                            $checkpointData = $checkpointData.'<span>Hoặc: </span>';
                        }
                        $checkpointData = $checkpointData.'<div class="promo-group-item-name ml-2"><b>'.$option->code.'</b> -'.$option->product_name.'</div>';
                        $checkpointData = $checkpointData.'<div class="ml-2">'.formatCurrency($option->qty).'</div>';
                        $checkpointData = $checkpointData.'<div class="ml-2">'.$option->unit_name.'</div>';
                        $checkpointData = $checkpointData.'</div>';
                    }
                    $checkpointData = $checkpointData.'</div>';
                }
                $checkpointData = $checkpointData.'</td>';
                $data = $data.$checkpointData;
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Hàng khuyến mãi</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;
    }
}
