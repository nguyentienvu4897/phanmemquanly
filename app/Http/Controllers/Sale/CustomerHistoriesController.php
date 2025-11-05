<?php

namespace App\Http\Controllers\Sale;

use App\Model\Sale\CustomerGroup;
use App\Model\Common\District;
use App\Employee;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use Illuminate\Http\Request;
use App\Model\Sale\CustomerVersion;
use App\Model\Sale\CustomerHistory;
use App\Http\Controllers\Controller;

class CustomerHistoriesController extends Controller
{
    protected $view = 'sale.customers';
    public function history($id) {
        $customerVersion = CustomerVersion::where('customer_versions.customer_id', $id)
            ->with(['employee_create' => function ($query) {
                $query->with(['info' => function ($q) {
                    $q->select(['id', 'fullname', 'image']);
                }])->select(['id', 'image', 'employee_info_id']);
            },
            'customer_histories' => function ($query) use ($id) {
                $query->where('customer_histories.customer_id', $id);
            }])->orderBy('created_at', 'DESC')->get();

        return view($this->view.'.history', compact('customerVersion'));
    }

    public function version($id) {
        $customerVersion = CustomerVersion::findOrFail($id);
        $customer = json_decode($customerVersion->customer_data);

        $nations = Nation::select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', '=', $customer->nation_id)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $customer->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $customer->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $customer->ward_id)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();
        return view($this->view.'.version', compact(['customer','nations', 'provinces', 'districts', 'wards', 'hamlets', 'groups']));
    }
}
