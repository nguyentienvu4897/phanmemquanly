<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use stdClass;
use App\Http\Controllers\Controller;

class LocationController extends Controller
{
    public function getLocationDetails(Request $request) {
        $ward = Ward::findOrFail($request->ward_id);
        $district = District::findOrFail($request->district_id);
        $province = Province::findOrFail($request->province_id);
        $nation = Nation::findOrFail($request->nation_id);
        $provinces = Province::select(['id', 'name'])->where('nation_id', $nation->id)->get();
        $districts = District::select(['id', 'name'])->where('province_id', $province->id)->get();
        $wards = Ward::select(['id', 'name'])->where('district_id', $district->id)->get();
        $hamlets = Hamlet::select(['id', 'name'])->where('ward_id', $ward->id)->get();
        $json = new stdClass();
        $json->success = true;
        $json->nation_id = $nation->id;
        $json->province_id = $province->id;
        $json->district_id = $district->id;
        $json->ward_id = $ward->id;
        $json->nations = Nation::select(['id', 'name'])->get();
        $json->provinces = $provinces;
        $json->districts = $districts;
        $json->wards = $wards;
        $json->hamlets = $hamlets;
        return Response::json($json);
    }

    //    Hàm lấy danh sách tỉnh theo quốc gia
    public function getProvinces($id, Request $request) {
        return Response::json(array(
            'success' => true,
            'data' => Province::where('nation_id', $id)->select(['id', 'name', 'nation_id'])->get()
        ));
    }

    //    Lấy danh sách huyện theo tỉnh
    public function getDistricts($id, Request $request) {
        return Response::json(array(
            'success' => true,
            'data' => District::where('province_id', $id)->select(['id', 'name', 'province_id'])->get()
        ));
    }

    //    Lấy danh sách xã theo huyện
    public function getWards($id, Request $request) {
        return Response::json(array(
            'success' => true,
            'data' => Ward::where('district_id', $id)->select(['id', 'name', 'district_id'])->get()
        ));
    }

    //    Lấy danh sách thôn theo xã
    public function getHamlets($id, Request $request) {
        return Response::json(array(
            'success' => true,
            'data' => Hamlet::where('ward_id', $id)->select(['id', 'name', 'ward_id'])->get()
        ));
    }
}
