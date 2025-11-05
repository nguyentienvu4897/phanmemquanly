<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use App\Model\Common\Config;
use App\Model\Warehouse\ProductExportRequest;
use Auth;

use function GuzzleHttp\json_encode;

class Service extends BaseModel
{
    public function products()
    {
        return $this->belongsToMany('App\Product', 'App\Model\Sale\ServiceHasProduct', 'service_id', 'product_id');
    }

    public function related_products()
    {
        return $this->belongsToMany(Product::class, 'App\Model\Sale\ServiceHasProduct', 'service_id', 'product_id');
    }

    public function maintains()
    {
        return $this->hasMany(ServiceMaintain::class, 'service_id', 'id');
    }

    public function service_levels()
    {
        return $this->hasMany(ServiceLevel::class, 'service_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function serviceQuotationItems()
    {
        return $this->hasMany(ServiceQuotationItem::class);
    }

    public function companies() {
        return $this->belongsToMany(Company::class, 'company_service_coefficients')->withPivot('coefficient');
    }

    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products', 'products.group', 'maintains', 'maintains.maintainLevels', 'service_levels', 'companies'
            ])->firstOrFail();
        $groupIds = [];
        $groups = [];
        foreach ($object->products as $product) {
            $group = $product->group;
            if (!in_array($group->id, $groupIds)) {
                $groupIds[] = $group->id;
                $groups[] = [
                    'id' => $group->id,
                    'name' => $group->name,
                    'products' => []
                ];
            }
            $idx = array_search($group->id, $groupIds);
            $groups[$idx]['products'][] = $product;
        }
        $object->groupIds = $groupIds;
        $object->groups = $groups;
        $serviceLevels = $object->service_levels->keyBy('order');

        /** @var ServiceMaintain $maintain */
        foreach ($object->maintains as $maintain) {
            $levels = [];
            foreach ($maintain->maintainLevels as $level) {

                if (!isset($levels[$level->order])) {
                    $levels[$level->order] = [
                        'level_id' => $level->level_id,
                        'note_maintenance_ids' => [$level->note_maintenance_id],
                        'quota_work' => isset($serviceLevels[$level->order]) ? $serviceLevels[$level->order]->quota_work : '',
                        'benefit_coefficient' => isset($serviceLevels[$level->order]) ? $serviceLevels[$level->order]->benefit_coefficient : '',
                        'key_word' => isset($serviceLevels[$level->order]) ? json_decode($serviceLevels[$level->order]->key_word, true) : '',
                        'base_price' => isset($serviceLevels[$level->order]) ? $serviceLevels[$level->order]->base_price : 0
                    ];
                } else {
                    $levels[$level->order]['note_maintenance_ids'][] = $level->note_maintenance_id;
                }
            }

            $maintain->levels = array_values($levels);
        }

        // đơn giá công theo từng công ty
        $object->company_work_price = $object->company ? $object->company->work_price : 0;
        $companies = $object->companies->map(function ($company) {
            $company->coefficient = $company->pivot->coefficient;
            return $company;
        });
        if (!count($object->companies)) {
            $companies = Company::all();
            foreach ($companies as $company) {
                $company->coefficient = 1;
            }
        }
        return [$object, $companies];
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'service_levels'=> function ($q) {
                $q->with('level');
            },
            'companies',
            'products' => function ($q) {
                $q->select(['products.id', 'products.name', 'products.code']);
            },
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->status == '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product)) {
            $product_ids = Product::where('name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')->pluck('id')->toArray();
            $ids = ServiceHasProduct::whereIn('product_id', $product_ids)->pluck('service_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if ($request->request_type == 'addition_annex') {
            $result = $result->whereHas('companies', function ($sql) {
                $sql->where('company_id', auth()->user()->info->id);
            });
        }

        if ($request->service_contract_id) {
            $service_ids = ServiceContractItem::query()->where('parent_id', $request->service_contract_id);
            if ($request->request_type == 'annex') {
                $service_ids = $service_ids->where('exported', 0)
                    ->where('qty','>', 0);
            }
            $service_ids = $service_ids->pluck('service_id')->toArray();
            $result = $result->whereIn('id', $service_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getDataAttribute()
    {
        $this->service_id = $this->id;
        $this->service_name = $this->name;
        $this->price = Auth::user()->info->company->work_price;
        $this->base_workdays = $this->workdays;
        $this->related_products = $this->related_products;
        return $this;
    }

    public function saveServiceMaintain($maintains)
    {

        $serviceMaintains = ServiceMaintain::query()->where('service_id', $this->id)->get();
        foreach ($serviceMaintains as $serviceMaintain) {
            $serviceMaintain->maintainLevels()->delete();
            $serviceMaintain->delete();
        }

        foreach ($maintains as $maintain) {
            $service_maintain = ServiceMaintain::create([
                'service_id' => $this->id,
                'name' => $maintain['name'],
                'unit_id' => $maintain['unit_id'],
                'quantity' => $maintain['quantity'],
            ]);
            if (isset($maintain['levels'])) {
                foreach ($maintain['levels'] as $key => $level) {
                    foreach ($level['note_maintenance_ids'] as $note_mantenance_id) {
                        ServiceMaintainLevel::create([
                            'service_maintain_id' => $service_maintain->id,
                            'level_id' => $level['level_id'],
                            'note_maintenance_id' => $note_mantenance_id,
                            'order' => $key + 1
                        ]);
                    }
                }
            }
        }

        $serviceLevels = isset($maintains[0]) ? $maintains[0]['levels'] : [];
        $levelInputIds = array_column($serviceLevels, 'level_id');

        $serviceLevelsIds = ServiceLevel::query()->where('service_id', $this->id)
            ->pluck('level_id')->toArray();

        $serviceLevelIdsDelete = array_diff($serviceLevelsIds, $levelInputIds);

        $serviceLevelsQuery =  ServiceLevel::query()->where('service_id', $this->id)
            ->whereIn('level_id', $serviceLevelIdsDelete);

        if(ServiceQuotationItem::whereIn('service_level_id', $serviceLevelsQuery->pluck('id'))->exists()) {
            return false;
        }

        $serviceLevelsQuery->delete();

        foreach ($serviceLevels as $key => $serviceLevel) {
            $model = ServiceLevel::query()->firstOrNew([
                'service_id' => $this->id,
                'level_id' => $serviceLevel['level_id']
            ]);

            $model->quota_work = $serviceLevel['quota_work'];
            $model->benefit_coefficient = $serviceLevel['benefit_coefficient'];
            $model->base_price = $serviceLevel['base_price'];
            $model->key_word = isset($serviceLevel['key_word']) ? json_encode($serviceLevel['key_word']) : null;
            $model->order = $key + 1;

            $model->save();
        }

        return true;
    }

    public function getDataForEditServiceQuotation($customer_id = null)
    {
        $company = $this->companies()->where('company_id', auth()->user()->info->company_id)->first();
        $coefficient = $company->pivot->coefficient;
        $this->service_levels->map(function ($sv) use ($coefficient, $company) {
            $sv->base_price = $sv->base_price * $coefficient;
            $sv->cost_price = $sv->quota_work * $company->work_price;
            return $sv;
        });
        $object = $this->toArray();
        $groups = [];
        foreach ($object['related_products'] as $product) {
            $accept = true;
            if (!empty($customer_id)) {
                $accept = ProductExportRequest::checkAllCustomerProduct($customer_id, $product['id']);
            }
            if($accept) {
                $group_id = $product['group']['id'];
                if (!isset($groups[$group_id])) {
                    $groups[$group_id] = $product['group'];
                }
                if (isset($groups[$group_id]['products'])) {
                    array_push($groups[$group_id]['products'], $product);
                } else {
                    $groups[$group_id]['products'] = [$product];
                }
            }
        }
        $object['related_products'] = array_values($groups);
        $object['price'] = $this->price;
        return $object;
    }

    public function getPrintDataAttribute()
    {
        $data = '';
        $service_maintains = $this->maintains;

        $levels = Level::query()->whereIn('id', $this->service_levels->pluck('level_id'))->get();

        $rowLevels = '';
        $tdLevels = '';

        if (count($levels)) {
            $tdLevels .= '<td style="text-align: center" colspan="' . count($levels) . '"><b>Cấp bảo dưỡng</b></td>';
            foreach ($levels as $level) {
                $rowLevels .= '<td style="text-align: center"">' . $level->name . '</td>';
            }
        }

        foreach ($service_maintains as $index => $val) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $val->name . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . $val->quantity . '</td>';

            $service_maintains_levels = ServiceMaintainLevel::query()->whereIn('service_maintain_id',
                $service_maintains->pluck('id')->toArray())
                ->whereIn('level_id', $this->service_levels->pluck('level_id'));

            foreach ($service_maintains_levels->where('service_maintain_id', $val->id)->get()
                         ->groupBy('level_id') as $maintainLevel) {

                $stringNote = NoteMaintenance::query()
                    ->whereIn('id', $maintainLevel->pluck('note_maintenance_id'))
                    ->get()->implode('key_name', ', ');

                $data = $data . '<td style="vertical-align: top; text-align: center">' . $stringNote . '</td>';
            }

            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top; width: 20%"> </td>';

            $data = $data . '</td>';
            $data = $data . '</tr>';
        }

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nội dung kiểm tra bảo dưỡng</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    ' . $tdLevels . '
                    <td style="text-align: center" colspan="2"><b>Kiểm tra</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                  ' . $rowLevels . '
                   <td style="text-align: center; width: 8%">Có</td>
                  <td style="text-align: center; width: 8%"">Không</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';

        $result['GHI_CHU'] = self::getNote();

        $noteService = $this->note;

        if ($noteService) {
            $data .= '<br><br> <span style="font-size: 19px">Ghi chú: ' . $noteService . '</span><br>' . $result['GHI_CHU'];
        } else {
            $data .= $result['GHI_CHU'];
        }

        return $data;
    }

    public static function getNote()
    {
        $data = '';
        $notes = NoteMaintenance::query()->get();

        foreach ($notes as $index => $val) {
            $data .= '<span style="font-size:15px">' . ($index + 1) . '. ' . $val->key_name . ' - ' . $val->name . '</span> <br>';
        }

        $data .= '<br><span style="font-size:16px">- Nội dung đề xuất:
.................................................................................................................................................................................................
.................................................................................................................................................................................................
.................................................................................................................................................................................................
</span><br>';

        $data .= '<br><table cellpadding="1" cellspacing="1" class="block no-border" style="width:827px">
	<tbody>
		<tr style="width:100%">
			<td style="width:20%; text-align: center; "><span style="font-family:Times New Roman,serif; font-size:14px">KỸ THUẬT VIÊN</span></td>
			<td style="width:20%"></td>
			<td style="width:20%"></td>
			<td style="width:20%"></td>
			<td style="width:20%; text-align: center;"><span style="font-family:Times New Roman,serif; font-size:14px">KHÁCH HÀNG</span></td>
		</tr>

		<tr style="width:100%">
			<td style="width:20%; text-align: center"><span style="font-family:Times New Roman,serif; font-size:16px;">(ký ghi rõ họ tên)</span></td>
			<td style="width:20%"></td>
			<td style="width:20%"></td>
			<td style="width:20%"></td>
			<td style="width:20%;text-align: center"><span style="font-family:Times New Roman,serif; font-size:16px; ">(ký ghi rõ họ tên)</span></td>
		</tr>
	</tbody>
</table>';

        return '<br>' . $data;
    }

    public function canDelete()
    {
        return !$this->products()->exists() && !$this->serviceQuotationItems()->exists();
    }

    public function deleteDB() {
        foreach ($this->maintains as $maintain) {
            $maintain->maintainLevels()->delete();
        }
        $this->maintains()->delete();
        $this->service_levels()->delete();
        $this->delete();
    }

    public static function getRateEffort() {
        return ServiceLevel::query()->select(['quota_work', 'level_id', 'service_id', 'benefit_coefficient'])->get();
    }
}
