<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FileHelper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\File;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use App\Product;

class HandoverAcceptanceRecord extends BaseModel
{
    public const DANG_TAO = 1;
    public const DUYET = 2;

    protected $dates = ['created_at', 'updated_at', 'date'];

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ]
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employee_create = Auth::user();
            $info = $employee_create->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->part_id = $info->part_id;
            $model->save();
        });
    }

    protected $fillable = [
        'code',
        'status',
        'contractable_id',
        'contractable_type',
        'contract_code',
        'customer_id',
        'customer_name',
        'identity_card_number',
        'customer_address',
        'customer_mobile',
        'handover_name',
        'handover_phone',
        'employee_id',
        'employee_name',
        'department_name',
        'date',
        'technical_staff_id',
        'technical_staff_name',
        'note',
        'company_id',
        'department_id',
        'part_id'
    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo|Employee
     */
    public function technical_staff()
    {
        return $this->belongsTo(Employee::class, 'technical_staff_id', 'id');
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function products()
    {
        return $this->hasMany(HandoverAcceptanceRecordProduct::class);
    }


    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.BBBG.";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return Auth::id() == $this->created_by && ($this->status == self::DANG_TAO);
    }

    /**
     * @return bool
     */
    public function canView()
    {
        return true;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::id() && in_array($this->status, [self::DANG_TAO]);
    }

    public static function searchProductWithContract($request) {
        $customer_id = $request->customer_id;
        $contract_code = $request->contract_code;
        $product_name = $request->product_name;
        $serial = $request->serial;
        $query = HandoverAcceptanceRecordProductSerial::leftJoin('handover_acceptance_record_products', 'handover_acceptance_record_products.id', 'handover_acceptance_record_product_serials.handover_acceptance_record_product_id')
                                                        ->leftJoin('handover_acceptance_records', 'handover_acceptance_records.id', 'handover_acceptance_record_products.handover_acceptance_record_id')
                                                        ->where('customer_id', '=', $customer_id);
        if(!empty($contract_code)) {
            $query = $query->where('contract_code', 'like', '%'.$contract_code.'%');
        }
        if(!empty($product_name)) {
            $query = $query->where(function ($q) use ($product_name) {
                $q->where('product_name', 'like', '%'.$product_name.'%')
                 ->orWhere('handover_acceptance_record_products.code', 'like', '%'.$product_name.'%');
            });
        }
        if(!empty($serial)) {
            $query = $query->where('serial', 'like', '%'.$serial.'%');
        }
        $query = $query->select(['handover_acceptance_record_products.*', 'handover_acceptance_record_product_serials.serial', 'handover_acceptance_record_product_serials.guarantee_day', 'handover_acceptance_record_product_serials.handover_date', 'handover_acceptance_record_product_serials.guarantee_date_expired', 'handover_acceptance_records.contract_code', 'handover_acceptance_record_product_serials.id as handover_acceptance_record_product_serial_id']);
        return $query;
    }

    public static function getData($id) {
        $handoverAcceptanceRecordProductSerial = HandoverAcceptanceRecordProductSerial::find($id);
        $handoverAcceptanceRecordProduct = HandoverAcceptanceRecordProduct::find($handoverAcceptanceRecordProductSerial->handover_acceptance_record_product_id);
        $handoverAcceptanceRecord = HandoverAcceptanceRecord::find($handoverAcceptanceRecordProduct->handover_acceptance_record_id);
        $product = Product::find($handoverAcceptanceRecordProduct->product_id);
        $result = [
            'base_product_id' => $handoverAcceptanceRecordProduct->product_id,
            'base_product_name' => $handoverAcceptanceRecordProduct->product_name,
            'handover_acceptance_record_product_serial_id' => $handoverAcceptanceRecordProductSerial->id,
            'has_recipe_product' => false,
            'recipe_products' => []
        ];
        $recipe_products = $product->recipe_products()->get();
        if(count($recipe_products) > 0) {
            $result['has_recipe_product'] = true;
            // TODO: Lưu mã con ở BBBG
            foreach($recipe_products as $recipe_product) {
                $item = [
                    'product_id' => $recipe_product->product->id,
                    'product_name' => $recipe_product->product->name,
                    'product_code' => $recipe_product->product->code,
                    'model_name' => $recipe_product->product->model->name,
                    'serial_number' => $handoverAcceptanceRecordProductSerial->serial,
                    'contract_code' => $handoverAcceptanceRecord->contract_code,
                    'handover_date' => Carbon::parse($handoverAcceptanceRecordProductSerial->handover_date)->format("d/m/Y"),
                    'guarantee_date_expired' => Carbon::parse($handoverAcceptanceRecordProductSerial->handover_date)->addDays($recipe_product->product->guarantee_day)->format("d/m/Y"),
                    'guarantee_day' => $recipe_product->product->guarantee_day,
                ];
                array_push($result['recipe_products'], $item);
            }
        } else {
            $item = [
                'product_id' => $handoverAcceptanceRecordProduct->product_id,
                'product_name' => $handoverAcceptanceRecordProduct->product_name,
                'product_code' => $handoverAcceptanceRecordProduct->code,
                'model_name' => $handoverAcceptanceRecordProduct->model_name,
                'serial_number' => $handoverAcceptanceRecordProductSerial->serial,
                'contract_code' => $handoverAcceptanceRecord->contract_code,
                'handover_date' => Carbon::parse($handoverAcceptanceRecordProductSerial->handover_date)->format("d/m/Y"),
                'guarantee_date_expired' => Carbon::parse($handoverAcceptanceRecordProductSerial->guarantee_date_expired)->format("d/m/Y"),
                'guarantee_day' => $handoverAcceptanceRecordProductSerial->guarantee_day,
            ];
            array_push($result['recipe_products'], $item);
        }
        return $result;
    }

    public static function getWarrantyDataReport($warranty_request) {
        $warranty_products = $warranty_request->rows;
        $results = [];

        foreach($warranty_products as $warranty_product) {
            $handoverAcceptanceRecordProductSerial = HandoverAcceptanceRecordProductSerial::find($warranty_product->handover_acceptance_record_product_serial_id);
            $handoverAcceptanceRecordProduct = HandoverAcceptanceRecordProduct::find($handoverAcceptanceRecordProductSerial->handover_acceptance_record_product_id);
            $handoverAcceptanceRecord = HandoverAcceptanceRecord::find($handoverAcceptanceRecordProduct->handover_acceptance_record_id);
            $item = [
                'base_product_id' => $warranty_product->base_product_id,
                'base_product_name' => $handoverAcceptanceRecordProduct->product_name,
                'handover_acceptance_record_product_serial_id' => $handoverAcceptanceRecordProductSerial->id,
                'has_recipe_product' => false,
                'recipe_products' => [[
                    'external_id' => $warranty_product->id,
                    'group_id' => $handoverAcceptanceRecordProduct->group_id,
                    'product_id' => $handoverAcceptanceRecordProduct->product_id,
                    'product_name' => $handoverAcceptanceRecordProduct->product_name,
                    'product_code' => $handoverAcceptanceRecordProduct->code,
                    'model_name' => $handoverAcceptanceRecordProduct->model_name,
                    'serial_number' => $handoverAcceptanceRecordProductSerial->serial,
                    'contract_code' => $handoverAcceptanceRecord->contract_code,
                    'handover_date' => Carbon::parse($handoverAcceptanceRecordProductSerial->handover_date)->format("d/m/Y"),
                    'guarantee_date_expired' => Carbon::parse($handoverAcceptanceRecordProductSerial->guarantee_date_expired)->format("d/m/Y"),
                    'guarantee_day' => $handoverAcceptanceRecordProductSerial->guarantee_day,
                ]]
            ];
            $exist = false;
            foreach($results as $index=> $result) {
                if($result['handover_acceptance_record_product_serial_id'] == $item['handover_acceptance_record_product_serial_id']) {
                    array_push($results[$index]['recipe_products'], $item['recipe_products'][0]);
                    $exist = true;
                }
            }
            if(!$exist) {
                array_push($results, $item);
            }
        }
        return $results;
    }

    public static function getWarrantyData($warranty_request) {
        $warranty_products = $warranty_request->rows;
        $results = [];
        foreach($warranty_products as $warranty_product) {
            $handoverAcceptanceRecordProductSerial = HandoverAcceptanceRecordProductSerial::find($warranty_product->handover_acceptance_record_product_serial_id);
            $handoverAcceptanceRecordProduct = HandoverAcceptanceRecordProduct::find($handoverAcceptanceRecordProductSerial->handover_acceptance_record_product_id);
            $handoverAcceptanceRecord = HandoverAcceptanceRecord::find($handoverAcceptanceRecordProduct->handover_acceptance_record_id);
            $item = [
                'base_product_id' => $warranty_product->base_product_id,
                'base_product_name' => $handoverAcceptanceRecordProduct->product_name,
                'handover_acceptance_record_product_serial_id' => $handoverAcceptanceRecordProductSerial->id,
                'has_recipe_product' => false,
                'recipe_products' => [[
                    'product_id' => $handoverAcceptanceRecordProduct->product_id,
                    'product_name' => $handoverAcceptanceRecordProduct->product_name,
                    'product_code' => $handoverAcceptanceRecordProduct->code,
                    'model_name' => $handoverAcceptanceRecordProduct->model_name,
                    'serial_number' => $handoverAcceptanceRecordProductSerial->serial,
                    'contract_code' => $handoverAcceptanceRecord->contract_code,
                    'handover_date' => Carbon::parse($handoverAcceptanceRecordProductSerial->handover_date)->format("d/m/Y"),
                    'guarantee_date_expired' => Carbon::parse($handoverAcceptanceRecordProductSerial->guarantee_date_expired)->format("d/m/Y"),
                    'guarantee_day' => $handoverAcceptanceRecordProductSerial->guarantee_day,
                ]]
            ];
            $exist = false;
            foreach($results as $index=> $result) {
                if($result['handover_acceptance_record_product_serial_id'] == $item['handover_acceptance_record_product_serial_id']) {
                    array_push($results[$index]['recipe_products'], $item['recipe_products'][0]);
                    $exist = true;
                }
            }
            if(!$exist) {
                array_push($results, $item);
            }
        }
        return $results;
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable.customer',
            'employee_create' => withInfo()
        ]);
        if ($request->type == 'all') {
            if (auth()->user()->can('Xem biên bản bàn giao nghiệm thu theo tổng công ty')) {
            } else if (auth()->user()->can('Xem biên bản bàn giao nghiệm thu theo công ty')) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem biên bản bàn giao nghiệm thu theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q2) {
                    $q2->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'for-business-staff') {
            $query->where('employee_id', auth()->user()->id);
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->contract_code)) {
            $query->whereHasMorph('contractable', [WrServiceContract::class, FirmContract::class],
                function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->contract_code . '%');
                });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($customer = $request->customer) {
            $query->whereHasMorph('contractable', [WrServiceContract::class, FirmContract::class],
                function ($q) use ($customer) {
                    $q->whereHas('customer', function ($q) use ($customer) {
                        $q->where('customer_id', $customer);
                    });
                });
        }

        if ($request->technical_staff_id) {
            $query->where('technical_staff_id', $request->technical_staff_id);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->date) {
            $query->where('date', Carbon::createFromFormat('d/m/Y', $request->date)->format('Y-m-d'));
        }

        return $query;
    }

    /**
     * @param $attachments
     * @param $delete_attachments
     */
    public function syncAttachments($attachments, $delete_attachments)
    {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'handover_acceptance_records', $this->id, self::class);
        }
    }

    public function syncProduct($products)
    {
        $handoverAcceptanceRecordProductIds = HandoverAcceptanceRecordProduct::where('handover_acceptance_record_id', $this->id)->pluck('id');
        HandoverAcceptanceRecordProductSerial::whereIn('handover_acceptance_record_product_id', $handoverAcceptanceRecordProductIds)->delete();
        HandoverAcceptanceRecordProduct::where('handover_acceptance_record_id', $this->id)->delete();
        foreach ($products as $item) {
            $handoverAcceptanceRecordProduct = new HandoverAcceptanceRecordProduct();
            $handoverAcceptanceRecordProduct->handover_acceptance_record_id = $this->id;
            $handoverAcceptanceRecordProduct->qty = $item['qty'];
            $handoverAcceptanceRecordProduct->product_id = $item['product_id'];
            $handoverAcceptanceRecordProduct->product_name = $item['product_name'];
            $handoverAcceptanceRecordProduct->code = $item['code'];
            $handoverAcceptanceRecordProduct->brand_id = $item['brand_id'];
            $handoverAcceptanceRecordProduct->group_id = $item['group_id'];
            $handoverAcceptanceRecordProduct->brand_name = $item['brand_name'];
            $handoverAcceptanceRecordProduct->model_id = $item['model_id'];
            $handoverAcceptanceRecordProduct->model_name = $item['model_name'];
            $handoverAcceptanceRecordProduct->unit_id = $item['unit_id'];
            $handoverAcceptanceRecordProduct->unit_name = $item['unit_name'];
            $handoverAcceptanceRecordProduct->save();

            if(!empty($item['serials'])) {
                foreach ($item['serials'] as $serialObj) {
                    $handoverAcceptanceRecordProductSerial = new HandoverAcceptanceRecordProductSerial();
                    $handoverAcceptanceRecordProductSerial->handover_acceptance_record_product_id = $handoverAcceptanceRecordProduct->id;
                    $handoverAcceptanceRecordProductSerial->serial = $serialObj['serial'];
                    $handoverAcceptanceRecordProductSerial->handover_date = $serialObj['handover_date'];
                    $handoverAcceptanceRecordProductSerial->guarantee_date_expired = $serialObj['guarantee_date_expired'];
                    $handoverAcceptanceRecordProductSerial->guarantee_day = $serialObj['guarantee_day'];
                    $handoverAcceptanceRecordProductSerial->note = $serialObj['note'];
                    $handoverAcceptanceRecordProductSerial->save();
                }
            }
        }
    }

}
