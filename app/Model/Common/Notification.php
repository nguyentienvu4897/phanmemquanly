<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Redis;
use Auth;
use App\Employee;

/**
 * @property string $url
 * @property string $content
 * @property int $receiver_id
 * @property int $created_by
 * @property int $status
 */
class Notification extends Model
{
    protected $fillable = [
        'url', 'content', 'receiver_id', 'created_by', 'status'
    ];

    public function sender()
    {
        return $this->belongsTo('App\Employee','created_by','id');
    }

    public function receiver()
    {
        return $this->belongsTo('App\Employee','receiver_id','id');
    }

    public function send() {
        Redis::publish("user_notification_".$this->receiver_id, messageFromNotification($this));
    }

	public static function sendNotify($user_id, $url, $content, $created_by = null)
    {
		if (!$created_by) $created_by = Auth::user()->id;
        $current_employee = \Session::get('current_employee');
        if ($current_employee) $created_by = $current_employee->id;
        $notification = new Notification();
        $notification->url = $url;
        $notification->content = $content;
        $notification->status = 0;
        $notification->receiver_id = $user_id;
        $notification->created_by = $created_by;
        $notification->save();
        Redis::publish("user_notification_" . $user_id, messageFromNotification($notification));
    }

	public static function sendNotifyWithPermission($permission, $url, $content, $created_by = null)
    {
		foreach(Employee::withPermission($permission) as $user) {
			self::sendNotify($user, $url, $content, $created_by);
        }
    }

	public static function sendNotifyWithPermissionInCompany($permission, $url, $content, $created_by = null)
    {
		foreach(Employee::withPermission($permission, Auth::user()->info->company_id) as $user) {
			self::sendNotify($user, $url, $content, $created_by);
        }
    }
}
