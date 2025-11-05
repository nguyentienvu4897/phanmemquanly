<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\PrintTemplateVariable;
use Illuminate\Http\Request;
use Response;
use stdClass;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Http\Traits\ResponseTrait;

class PrintTemplateVariableController extends Controller
{
    use ResponseTrait;

    public function getVariables(Request $request) {
        $variables = PrintTemplateVariable::query()->where('template_type_id', $request->template_type_id)->get();
        $grouped = $variables->groupBy('group');

        $result = [];
        foreach ($grouped as $key => $group) {
            // nhóm bên liên quan key = 2
            if($key == 2) {
                $objects = [];
                $type_ncc = [];
                $type_cty = [];
                $type_kh = [];
                foreach ($group as $item) {
                    if($item->type == 1) {
                        $type_ncc[] = $item;
                    } else if ($item->type == 2) {
                        $type_cty[] = $item;
                    } else {
                        $type_kh[] = $item;
                    }
                }

                $objects[] = [
                    'stt' => 1,
                    'type' => 'ncc',
                    'items' => $type_ncc
                ];

                $objects[] = [
                    'stt' => 2,
                    'type' => 'cty',
                    'items' => $type_cty
                ];

                $objects[] = [
                    'stt' => 3,
                    'type' => 'kh',
                    'items' => $type_kh
                ];

                $result[] = [
                    'stt' => convertToRoman($key),
                    'group' => PrintTemplateVariable::GROUP[$key],
                    'objects' => $objects
                ];

            } elseif ($key == 4) {
                $objects = [];
                $type_dia_chi_giao_hang = [];
                $type_thoi_gian_giao_hang = [];
                $dia_chi_nhan = [];
                foreach ($group as $item) {
                    if($item->type == 3) {
                        $type_dia_chi_giao_hang[] = $item;
                    } elseif($item->type == 4) {
                        $type_thoi_gian_giao_hang[] = $item;
                    } elseif($item->type == 5) {
                        $dia_chi_nhan[] = $item;
                    }
                }

                $objects[] = [
                    'stt' => 1,
                    'type' => 'dia_chi_giao_hang',
                    'items' => $type_dia_chi_giao_hang
                ];

                $objects[] = [
                    'stt' => 2,
                    'type' => 'thoi_gian_giao_hang',
                    'items' => $type_thoi_gian_giao_hang
                ];

                $objects[] = [
                    'stt' => 3,
                    'type' => 'dia_chi_nhan',
                    'items' => $dia_chi_nhan
                ];

                $result[] = [
                    'stt' => convertToRoman($key),
                    'group' => PrintTemplateVariable::GROUP[$key],
                    'objects' => $objects
                ];
            } else {
                $result[] = [
                    'stt' => (!isset($grouped[4]) && $key != 3 && $key != 1) ? convertToRoman(4) : convertToRoman($key),
                    'group' => PrintTemplateVariable::GROUP[$key],
                    'objects' => [
                        [
                            'type' => null,
                            'items' => $group
                        ]
                    ]
                ];
            }
        }

        return $this->responseSuccess($result);
    }

    public function update(Request $request, $printTemplateType)
    {
        $json = new stdClass();

        PrintTemplateVariable::query()->where('template_type_id', $printTemplateType)->delete();

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_BAN_HANG) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType1());
        }

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_NHAP_KHAU) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType3());
        }

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_TRONG_NUOC_THEO_HANG) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType4());
        }

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_TRONG_NUOC_TU_DO) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType5());
        }

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_DICH_VU) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType6());
        }

        if($printTemplateType == PrintTemplateVariable::HOP_DONG_NGUYEN_TAC) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType7());
        }

        if($printTemplateType == PrintTemplateVariable::BIEN_BAN_GIAO_NHAN_HANG) {
            DB::table('print_template_variables')->insert(PrintTemplateVariable::variablesType12());
        }

        $json->status = true;
        $json->message = 'Cập nhật biến mẫu in thành công';

        return Response::json($json);
    }

}
