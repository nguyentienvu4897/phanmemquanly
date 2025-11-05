<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use Auth;
use stdClass;
use App\Model\Common\Notification;
use DB;
use App\Http\Controllers\Controller;
use Exception;

class NotificationsController extends Controller
{
    //Lấy danh sách thông báo của user
    public function index(Request $request)
    {
        $skip = (int) $request->get("skip");
        $notifications = Notification::leftJoin('employees', 'notifications.created_by', '=', 'employees.id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->where('receiver_id', Auth::user()->id)
            ->where(function($q) {
                $q->where('expired_date', NULL)
                    ->orWhere('expired_date', '>=', date('Y-m-d'));
            })
            ->select(['notifications.*', 'employee_infos.fullname as sender_name', DB::raw("IF (employees.image IS NULL, employee_infos.image, employees.image) as sender_avatar")])
            ->orderBy('created_at', 'DESC')
            ->skip($skip)
            ->take(10)
            ->get();
        $unread = Notification::where([
                ["receiver_id", Auth::user()->id],
                ["seen", '!=', 1]
            ])
            ->where(function($q) {
                $q->where('expired_date', NULL)
                    ->orWhere('expired_date', '>=', date('Y-m-d'));
            })
            ->count();
        $data = [
            "notifications" => $notifications,
            "unread" => $unread
        ];
        return Response::json(array(
            'success' => true,
            'data' => $data
        ));
    }

    public function read(Request $request, $id) {
        DB::beginTransaction();
        try {
            if (empty($request->notification_url)) return Response::json(['success' => true]);
            if ($id > 0) {
                Notification::where('id', $id)
                    ->update(['status' => 1, 'seen' => 1]);
            } else {
                Notification::where('url', $request->notification_url)
                    ->where('receiver_id', Auth::user()->id)
                    ->update(['status' => 1, 'seen' => 1]);
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
        }
        return Response::json(['success' => true]);

    }

    public function readAll() {
        DB::beginTransaction();
        try {
            DB::commit();
            Notification::where('receiver_id', Auth::user()->id)->update(['seen' => 1]);
            return Response::json([
                'success' => true,
            ]);
        } catch (Exception $e) {
            DB::rollback();
        }
    }

    public function list() {
        return view('common.notifications.list');
    }
}
