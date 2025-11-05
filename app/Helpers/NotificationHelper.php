<?php

namespace App\Helpers;

use App\Employee;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class NotificationHelper
{
    /**
     * @param $role
     * @param $url
     * @param $content
     */
    public static function sendNotifyWithRole($role, $url, $content)
    {
        $auth = auth()->user();
        $company_id = $auth->info->company_id;
        $users = Employee::whereHas('roles', function ($q) use ($role) {
            $q->where('name', $role);
        })->get();

        foreach ($users as $user) {
            if ($user->info->company_id == $company_id) {
                self::sendNotify($user, $url, $content);
            }
        }
    }

    /**
     * @param $permission
     * @param $url
     * @param $content
     * @param null $is_same_department
     */
    public static function sendNotifyWithPermission($permission, $url, $content, $is_same_department = false)
    {
        $auth = \Session::get('current_employee');
        if(auth()->user()) {
            $auth = auth()->user();
        }
        $company_id = $auth->info->company_id;
        $department_id = $auth->info->department_id;
        $users = Employee::permission($permission)->get();
        if ($is_same_department) {
            foreach ($users as $user) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', $user->id)
                    ->where('company_id', $user->info->company_id)->pluck('department_id')->toArray();
                if ($user->info->company_id == $company_id && in_array($department_id, $departments)) {
                    self::sendNotify($user, $url, $content);
                }
            }
        } else {
            foreach ($users as $user) {
                if ($user->info->company_id == $company_id) {
                    self::sendNotify($user, $url, $content);
                }
            }
        }
    }

    /**
     * @param $permission
     * @param $url
     * @param $content
     * @param null $is_same_department
     */
    public static function sendNotifyWithToDiffrentCompanyPermission($permission, $url, $content, $company_id)
    {
        $users = Employee::permission($permission)->get();
        foreach ($users as $user) {
            if ($user->info->company_id == $company_id) {
                self::sendNotify($user, $url, $content);
            }
        }
    }

    public static function sendNotifyWithCompany($url, $content, $company_id, $created_by)
    {
        $users = Employee::query()->whereHas('info', function ($sql) use ($company_id) {
           $sql->where('company_id', $company_id);
        })->get();
        foreach ($users as $user) {
            self::sendNotify($user, $url, $content, $created_by);
        }
    }

    public static function sendNotifyWithDepartment($permission, $url, $content, $department_id)
    {
        $auth = auth()->user();
        $users = Employee::permission($permission)->get();
        foreach ($users as $user) {
            if ($user->info->department_id == $department_id) {
                self::sendNotify($user, $url, $content);
            }
        }
    }

    /**
     * @param $user
     * @param $url
     * @param $content
     * @param $created_by
     * @return void
     */
    public static function sendNotify($user, $url, $content, $created_by = null)
    {
		$receiver_id = is_numeric($user) ? $user : $user->id;
        $notification = new Notification();
        $current_employee = \Session::get('current_employee');
        $auth_id = Auth::id();
        if ($current_employee) $auth_id = $current_employee->id;
        $notification->url = $url;
        $notification->content = $content;
        $notification->status = 0;
        $notification->receiver_id = $receiver_id;
        $notification->created_by = $created_by ? : $auth_id;
        $notification->save();
        try {
            Redis::publish("user_notification_" . $receiver_id, messageFromNotification($notification));
        } catch (\Exception $exception) {
            Log::error($exception);
        }

    }
}
