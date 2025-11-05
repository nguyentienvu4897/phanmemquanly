@extends('layouts.app')
@section('css')
<style>
    #notifications-list {
        max-height: calc(100vh - 350px);
        overflow: auto;
    }
    .notification-item:hover {
        background-color: #eee!important;
    }
</style>
@endsection
@section('title')
    Thông báo
@endsection

@section('content')
<div class="row" ng-controller="NotificationList" ng-cloak>
    <div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div id="notifications-list">
                    <div class="d-flex align-items-center notification-item border-bottom p-2" ng-click="showNotification(notification)"
                        ng-class="{'unread': notification.status == 0}" ng-repeat="notification in notifications">
                        <img class="align-self-center" width="50" height="50" ng-src="<% notification.sender_avatar || '/images/default-avatar.png' %>"
                            alt="<% notification.sender_name %>">
                        <div class="ml-2">
                            <p class="notification-msg" ng-bind-html="trustAsHtml(notification.content)"></p>
                            <span class="notification-time"><% calculateTime(notification.created_at) %></span>
                        </div>
                    </div>
                    <div ng-if="!notifications || loading" class="text-center p-2">
                        <i class="fa fa-spin fa-spinner"></i>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('script')
<script>
    app.controller('NotificationList', function ($scope, $http, $sce) {
        $scope.notifications = [];
        var hasMore = true;

        $scope.showNotification = function(notification) {
            if (notification.id) {
                var url = "/admin/notifications/" + notification.id + "/read";
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            window.location.href = notification.url;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                });
            } else window.location.href = notification.url;
        }

        $scope.calculateTime = function(time) {
            if (!time) return 'Vài giây trước';
            time = new Date(time).getTime();
            var now = Date.now();
            var diff = now - time;
            if (diff < 0) return '';
            if (Math.round(diff / 31536000000) > 0) return Math.round(diff / 31536000000) + " năm trước";
            if (Math.round(diff / 2592000000) > 0) return Math.round(diff / 2592000000) + " tháng trước";
            if (Math.round(diff / 604800000) > 0) return Math.round(diff / 604800000) + " tuần trước";
            if (Math.round(diff / 86400000) > 0) return Math.round(diff / 86400000) + " ngày trước";
            if (Math.round(diff / 3600000) > 0) return Math.round(diff / 3600000) + " giờ trước";
            if (Math.round(diff / 60000) > 0) return Math.round(diff / 60000) + " phút trước";
            return "Vài giây trước";
        }

        $scope.getMoreNotification = function() {
            $scope.loading = true;
            $scope.$applyAsync();
            $.ajax({
                url: "{{ route('notificationIndex') }}?skip=" + $scope.notifications.length,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        $scope.unread = response.data.unread;
                        $scope.notifications = $scope.notifications.concat(response.data.notifications);
                        if (!response.data.notifications.length) hasMore = false;
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $scope.getMoreNotification();

        $('#notifications-list').on('scroll', function() {
            if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight) {
                if (hasMore) $scope.getMoreNotification();
            }
        })
    })
</script>
@endsection
