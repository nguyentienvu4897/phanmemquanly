<?php

namespace App\Model\Sale;

use App\BaseModel;

class ContractApproveHistory extends BaseModel
{
    protected $fillable = ['contractable_id', 'contractable_type', 'created_by', 'updated_by', 'receiver_id', 'note', 'type'];
    protected $table = 'contract_approver_histories';

    public CONST CHUYEN_DUYET = 1;
    public CONST CHUYEN_DUYET_HIEU_LUC = 2;
    public CONST DUYET = 3;
    public CONST DUYET_HIEU_LUC = 4;


    // quyết toán hợp đồng
    public CONST TRUONG_PHONG_DUYET = 5;
    public CONST KE_TOAN_DUYET = 6;

    public CONST KHONG_DUYET = 7;

    public const TYPES = [
        1 => 'chuyển duyệt',
        2 => 'chuyển duyệt hiệu lực',
        3 => 'duyệt hợp đồng',
        4 => 'duyệt hiệu lực',
        5 => 'Trưởng phòng duyệt quyết toán',
        6 => 'Kế toán duyệt quyết toán',
        7 => 'không duyệt',
     ];

    public function receiver()
    {
        return $this->belongsTo('App\Employee','receiver_id','id');
    }
}
