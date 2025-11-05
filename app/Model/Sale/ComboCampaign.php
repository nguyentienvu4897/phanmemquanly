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
use App\Model\Product\Unit;

class ComboCampaign extends BaseModel
{

    public static function boot() {
        parent::boot();

        static::deleting(function($combo) { // before delete() method call this
            $combo->checkpoints->map(function ($object) {
                $object->delete();
            });
            $combo->products()->delete();
        });
    }

    public CONST TOAN_BO = 1;
    public CONST MOT_PHAN = 2;

    public function products() {
        return $this->hasMany('App\Model\Sale\ComboCampaignProduct', 'parent_id', 'id');
    }

    public function campaign_groups() {
        return $this->hasMany('App\Model\Sale\ComboCampaignGroup', 'parent_id', 'id');
    }

    public function promotions() {
        return $this->hasMany('App\Model\Sale\ComboCampaignPromotion', 'parent_id', 'id');
    }

    public function checkpoints() {
        return $this->hasMany(ComboCampaignCheckpoint::class, 'parent_id', 'id');
    }

    public function category () {
        return $this->belongsTo('App\Model\Sale\ComboCategory', 'combo_category_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'units' => withUnits(),
                    ]);
                },
                'checkpoints' => function($q1) {
                    $q1->with([
                        'groups' => function($q2) {
                            $q2->with([
                                'options' => function($q3) {
                                    $q3->with([
                                        'products' => function($q4) {
                                            $q4->with([
                                                'units' => withUnits(),
                                            ]);
                                        }
                                    ]);
                                }
                            ]);
                        }
                    ]);
                },
                'promotions' => function($q) {
                    $q->with([
                        'units' => withUnits(),
                    ]);
                }
            ])
            ->firstOrFail();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'products',
                'checkpoints' => function($q1) {
                    $q1->with([
                        'groups' => function($q2) {
                            $q2->with([
                                'options' => function($q3) {
                                    $q3->with([
                                        'products'
                                    ]);
                                }
                            ]);
                        }
                    ]);
                },
                'employee_create.info',
                'promotions' => function($q) {
                    $q->with([
                        'units' => withUnits(),
                    ]);
                }
            ])
            ->firstOrFail();
    }

    public static function getDataForUse($id) {
        $data = self::where('id', $id)
            ->with([
                'products',
                'checkpoints' => function($q1) {
                    $q1->with([
                        'groups' => function($q2) {
                            $q2->with([
                                'options' => function($q3) {
                                    $q3->with([
                                        'products' => function($q4) {
                                            $q4->with([
                                                'product' => function($q5) {
                                                    $q5->with([
                                                        'brand' => function($q6) {
                                                            $q6->select(['id', 'name']);
                                                        },
                                                        'origin' => function($q6) {
                                                            $q6->select(['id', 'name']);
                                                        },
                                                    ])->select(['id', 'brand_id', 'origin_id', 'avatar']);
                                                },
                                            ])->select(['*', 'id as combo_option_product_id']);
                                        }
                                    ])->select(['*', 'id as combo_option_id']);
                                }
                            ])->select(['*', 'id as combo_group_id']);
                        }
                    ]);
                },
            ])
            ->select(['*', 'id as combo_campaign_id'])
            ->firstOrFail();
        for($i = 0; $i < count($data['products']); $i++) {
            $p_data = $data['products'][$i]->product->data;
            $data['products'][$i]['units'] = $p_data['units'];
            $data['products'][$i]['brand'] = $p_data['brand'];
            $data['products'][$i]['brand_name'] = $p_data['bannd_name'];
            $data['products'][$i]['model'] = $p_data['model'];
            $data['products'][$i]['gallery'] = $p_data['gallery'];
            $data['products'][$i]['avatar'] = $p_data['avatar'];
            $data['products'][$i]['full_avatar'] = $p_data['full_avatar'];
            $data['products'][$i]['origin_name'] = $p_data['origin_name'];
            $data['products'][$i]['origin'] = $p_data['origin'];
            $data['products'][$i]['product_galleries'] = $p_data['product_galleries'];
            $data['products'][$i]['vat_percent'] = $p_data['vat_percent'];
        }
        return $data;
    }

    public function softDelete() {
        ComboCampaignGroup::where('parent_id', $this->id)->delete();
        ComboCampaignProduct::where('parent_id', $this->id)->delete();
        ComboCampaignPromotion::where('parent_id', $this->id)->delete();
        $checkpoint_ids = ComboCampaignCheckpoint::where('parent_id', $this->id)->pluck('id')->toArray();
        $checkpoint_group_ids = ComboCampaignCheckpointGroup::whereIn('parent_id', $checkpoint_ids)->pluck('id')->toArray();
        $checkpoint_group_option_ids = ComboCampaignCheckpointGroupOption::whereIn('parent_id', $checkpoint_group_ids)->pluck('id')->toArray();
        ComboCampaignCheckpointGroupOptionProduct::whereIn('parent_id', $checkpoint_group_option_ids)->delete();
        ComboCampaignCheckpointGroupOption::whereIn('parent_id', $checkpoint_group_ids)->delete();
        ComboCampaignCheckpointGroup::whereIn('parent_id', $checkpoint_ids)->delete();
        ComboCampaignCheckpoint::where('parent_id', $this->id)->delete();
        $this->delete();
    }

    public function syncGroup($group_ids, $combo_campaign_ids) {
        foreach($this->campaign_groups as $p) {
            $p->delete();
        }
        foreach($group_ids as $group_id) {
            $group_id = (int)$group_id;
            if(!empty($combo_campaign_ids[$group_id])) {
                $p = new ComboCampaignGroup();
                $p->parent_id = $this->id;
                $p->combo_campaign_id = $combo_campaign_ids[$group_id];
                $p->save();
            }
        }
    }

    public function syncDetails($products, $checkpoints, $promotions) {
        foreach($this->products as $p) {
            $p->delete();
        }
        foreach($this->promotions as $pr) {
            $pr->delete();
        }
        foreach($this->checkpoints as $c) {
            $c->selfRemove();
        }
        foreach($products as $pro) {
            $product = Product::where('id', $pro['product_id'])->select(['id', 'name', 'model_id', 'code'])->firstOrFail();
            $model = ProductModel::where('id', $product->model_id)->select(['id', 'name'])->firstOrFail();
            $unit = Unit::where('id', $pro['unit_id'])->select(['id', 'name'])->firstOrFail();
            $p = new ComboCampaignProduct();
            $p->parent_id = $this->id;
            $p->product_id = $pro['product_id'];
            $p->product_name = $product->name;
            $p->model_id = $product->model_id;
            $p->model_name = $model->name;
            $p->code = $product->code;
            $p->max_qty = $pro['max_qty'];
            $p->buy_qty = empty($pro['buy_qty']) ? 0 : $pro['buy_qty'];
            $p->note = empty($pro['note']) ? null : $pro['note'];
            $p->unit_id = $unit->id;
            $p->unit_name = $unit->name;
            $p->unit_coefficient = Product::getUnitCoefficient($pro['product_id'], $pro['unit_id']);
            $p->save();
        }
        if(!empty($promotions)) {
            foreach($promotions as $pro) {
                $product = Product::where('id', $pro['product_id'])->select(['id', 'name', 'model_id', 'code'])->firstOrFail();
                $model = ProductModel::where('id', $product->model_id)->select(['id', 'name'])->firstOrFail();
                $unit = Unit::where('id', $pro['unit_id'])->select(['id', 'name'])->firstOrFail();
                $p = new ComboCampaignPromotion();
                $p->parent_id = $this->id;
                $p->product_id = $pro['product_id'];
                $p->product_name = $product->name;
                $p->model_id = $product->model_id;
                $p->model_name = $model->name;
                $p->code = $product->code;
                $p->qty = $pro['qty'];
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->unit_coefficient = Product::getUnitCoefficient($pro['product_id'], $pro['unit_id']);
                $p->save();
            }
        }
        foreach($checkpoints as $checkpoint) {
            $c = new ComboCampaignCheckpoint();
            $c->parent_id = $this->id;
            $c->qty = $checkpoint['qty'];
            $c->save();
            $c->syncGroups($checkpoint['groups']);
        }
    }

    public function canEdit() {
        if ($this->category->approved) return false;
        // $exist_export = ProductExportRequestDetail::where('combo_campaign_id', $this->id)->first();
        // if ($exist_export) return false;
        return Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canChangeStatus() {
        return $this->category->approved && Auth::user()->id == $this->created_by && Auth::user()->can('Quản lý khuyến mại');
    }

    public function canView() {
        return true;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'category',
            'employee_create' => withInfo(),
        ]);

        if ($request->type == 'active') {
            $from_date = !empty($request->from_date) ? Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d') : date('Y-m-d');
            $to_date = !empty($request->to_date) ? Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') : date('Y-m-d');
            $active_categories = ComboCategory::where('approved', true)
                ->where('status', 1)
                ->where('from_date', '<=', $from_date)
                ->where('to_date', '>=', $to_date)
                ->pluck('id')
                ->toArray();

            $result = $result->whereIn('combo_category_id', $active_categories)->where('status', 1);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->category)) {
            $result = $result->where('combo_category_id', $request->category);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product_id)) {
            $ids = ComboCampaignProduct::where('product_id', $request->product_id)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if ($request->model_name) {
            $result->whereHas('products', function ($sql) use ($request) {
                $sql->where('model_name', 'like' , "%$request->model_name%");
            });
        }

        if ($request->productCode) {
            $result->whereHas('products', function ($sql) use ($request) {
                $sql->where('code', 'like' , "%$request->productCode%");
            });
        }

        if ($request->productName) {
            $result->whereHas('products', function ($sql) use ($request) {
                $sql->where('product_name', 'like' , "%$request->productName%");
            });
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getListDataForUse($request) {
        $result = self::with([
            'category',
            'employee_create' => withInfo(),
        ]);

        if ($request->type == 'active') {
            $from_date = !empty($request->from_date) ? Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d') : date('Y-m-d');
            $to_date = !empty($request->to_date) ? Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') : date('Y-m-d');
            $active_categories = ComboCategory::where('approved', true)
                ->where('status', 1)
                ->where('from_date', '<=', $from_date)
                ->where('to_date', '>=', $to_date)
                ->pluck('id')
                ->toArray();

            $result = $result->whereIn('combo_category_id', $active_categories)->where('status', 1);
        }
        return $result->get();
    }

    public static function checkActive($id, $customer_id, $employee_id) {
        $object = self::findOrFail($id);
        $combo = $object->category;
        if ($object->status != 1 || !$combo->approved || $combo->status != 1 || $combo->from_date > date('Y-m-d') || $combo->to_date < date('Y-m-d')) return false;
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

    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['MA_CHUONG_TRINH']= $this->code;
        $result['TEN_CHUONG_TRINH']= $this->name;
        $result['TU_NGAY']= Carbon::parse($this->category->from_date)->format("d/m/Y");;
        $result['DEN_NGAY']= Carbon::parse($this->category->to_date)->format("d/m/Y");;
        $result['TRANG_THAI']= $this->category->status == 1 ? 'Kích hoạt' : 'Chưa áp dụng';
        $result['NGUOI_TAO']= $this->employee_create->fullname;
        $result['GHI_CHU']= $this->category->note;
        $result['NGUOI_LAP']= $this->employee_create->fullname;
        $result['CHI_TIET'] = $this->product_table;
        $result['MOC_KHUYEN_MAI'] = $this->khuyen_mai_table;
        return $result;
    }

    public function getProductTableAttribute($value) {
        $data = '';
        $products = self::getDataForShow($this->id)->products;
        foreach ($products as $indexProduct => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td class="v-align-middle text-center">'.($indexProduct + 1).'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->product_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->model_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->code.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->unit_name.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }

    public function getListKhuyenMaiAttribute($value) {
        $data = [];
        $checkpoints = self::getDataForShow($this->id)->checkpoints;
        foreach ($checkpoints as $index => $checkpoint) {
            foreach ($checkpoint->groups as $indexGroup => $group) {
                foreach ($group->options as $indexOption => $o) {
                    if($this->type == '1') {
                        $text = 'Mua '.formatCurrency($checkpoint->qty).' combo nhận ';
                    } else {
                        $text = 'Mua '.formatCurrency($checkpoint->qty).' nhận ';
                    }
                    $productListText = [];
                    foreach($o->products as $indexProduct => $p) {
                        $productText = formatCurrency($p->qty).' '.$p->unit_name.' '.$p->product_name.'-'.$p->code;
                        array_push($productListText, $productText);
                    }
                    $text = $text.implode(' và ', $productListText);
                    array_push($data, $text);
                }
            }
        }
        return implode('<br><b>Hoặc</b><br>', $data);
    }

    public function getKhuyenMaiTableAttribute($value)
    {
        $data = '';
        $checkpoints = self::getDataForShow($this->id)->checkpoints;
        foreach ($checkpoints as $index => $checkpoint) {
            $data = $data.'<tr>';
            $data = $data.'<td class="v-align-middle text-center">'.($index + 1).'</td>';
            $data = $data.'<td class="v-align-middle">'.formatCurrency($checkpoint->qty).'</td>';
            $checkpointData = '<td style="min-width: 400px">';
            foreach ($checkpoint->groups as $indexGroup => $group) {
                $checkpointData .= '<div class="border mb-2 promo-group p-2">';
                foreach ($group->options as $indexOption => $o) {
                    $checkpointData .= '<div class="d-flex align-items-center">';
                    if ($indexOption == 0) $checkpointData .= '<b style="width: 50px">Nhận: </b>';
                    else $checkpointData .= '<b style="width: 50px">Hoặc: </b>';
                    $checkpointData .= '<div class="border mb-2 p-2">';
                    foreach($o->products as $indexProduct => $p) {
                        $checkpointData .= '<div class="d-flex promo-group-item m-1 align-items-center">';
                        if (count($o->products) > 1) {
                            if ($indexProduct == 0) $checkpointData .= '<span style="width: 50px">Nhận: </span>';
                            else $checkpointData .= '<span style="width: 50px">Và: </span>';
                        } else $checkpointData .= '<span style="width: 50px"> </span>';
                        $checkpointData .= '<div class="promo-group-item-name ml-2"><b>'.$p->code.'</b> - '.$p->product_name.'</div>';
                        $checkpointData .= '<div class="ml-2">'.$p->qty.'</div>';
                        $checkpointData .= '<div class="ml-2">'.$p->unit_name.'</div>';
                        $checkpointData .= '</div>';
                    }
                    $checkpointData .= '</div>';
                    $checkpointData .= '</div>';
                }
                $checkpointData .= '</div>';
            }
            $checkpointData = $checkpointData.'</td>';
            $data = $data.$checkpointData;
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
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

    public function generateCode() {
        $this->code = "CTKM-".generateCode(5, $this->id);
        $this->save();
    }
}
