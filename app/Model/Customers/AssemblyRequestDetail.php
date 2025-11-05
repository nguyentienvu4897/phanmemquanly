<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use GuzzleHttp\Psr7\UploadedFile;
use Tymon\JWTAuth\Claims\Custom;

class AssemblyRequestDetail extends BaseModel
{

    protected $fillable = [
        'id',
        'assembly_request_id',
        'product_code',
        'product_id',
        'product_name',
        'model_name',
        'model_id',
        'unit_id',
        'unit_name',
        'unit_coefficient',
        'qty',
        'brand_id',
        'brand_name',
        'need',
        'exportable_id',
        'exportable_code',
        'exportable_type',
    ];


    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getAssigningQty() {
        $query = WrAssignTaskAssemble::query()
            ->leftJoin('wr_assign_tasks', 'wr_assign_tasks.id', '=', 'wr_assign_task_assembles.wr_assign_task_id')
            ->whereNull('wr_assign_tasks.parent_id')
            ->where('wr_assign_tasks.assembly_request_id', $this->assembly_request_id)
            ->whereIn('wr_assign_tasks.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA])
            ->where('wr_assign_task_assembles.product_id', $this->product_id)
            ->where('wr_assign_task_assembles.model_id', $this->model_id)
            ->where('wr_assign_task_assembles.unit_id', $this->unit_id)
            ->where('wr_assign_task_assembles.product_code', $this->product_code)
            ->sum('wr_assign_task_assembles.qty');
        return $query;
    }

}
