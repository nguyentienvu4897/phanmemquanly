<?php

namespace App\Http\Controllers\Common;

use App\Http\Traits\ResponseTrait;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Common\PickUpAddress;
use App\Model\Sale\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PickUpAddressController extends Controller
{
    use ResponseTrait;

    public function index() {
        return view('common.pick_up_address.index');
    }

    public function searchData(Request $request)
	{
		$pick_up_address = Supplier::searchPickUpAddress($request);

        return $this->responseSuccess($pick_up_address);
	}

    public function update(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'pick_up_addresses' => 'nullable|array',
                'pick_up_addresses.*.condition_id' => 'required',
                'pick_up_addresses.*.address' => 'required_if:pick_up_addresses.*.start_port_id,null',
                'pick_up_addresses.*.start_port_id' => 'required_if:pick_up_addresses.*.address,null',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $supplier = Supplier::query()->find($id);
            PickUpAddress::query()->where('supplier_id', $id)->delete();
            foreach($request->pick_up_addresses as $pick_up) {
                $p = new PickUpAddress();
                $p->supplier_id = $supplier->id;
                $p->supplier_name = $supplier->fullname;
                $p->condition_id = $pick_up['condition_id'];
                $p->address = $pick_up['address'] ?? null;
                $p->start_port_id = $pick_up['start_port_id'] ?? null;
                $p->save();
            }

            DB::commit();

            return $this->responseSuccess('', 'Sửa thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

}
