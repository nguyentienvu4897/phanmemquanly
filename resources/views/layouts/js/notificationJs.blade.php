<script>
    var audio = document.getElementById('notification-audio');
    app.controller('Notification', function ($scope, $http, $sce) {
        $scope.unread = 0;
        $scope.notifications = [];
        var hasMore = true;

        getMoreNotification();

        // socket.on('notification', function(data) {
        //     data = JSON.parse(data);
        //     $scope.notifications.unshift(data);
        //     $scope.unread++;
        //     audio.currentTime = 0;
        //     audio.play();
        //     toastr.success(data.content);
        //     $scope.$applyAsync();
        // })

        $scope.showNotification = function(notification) {
            var url = "/admin/notifications/" + (notification.id ? notification.id : 0) + "/read?notification_url=" + notification.url;
            sendRequest({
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
        }

        $scope.readAll = function() {
            var url = "/admin/notifications/readAll";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $scope.unread = 0;
                }
            });
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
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

        function getMoreNotification() {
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
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $('#notification-list').on('scroll', function() {
            if($(this).scrollTop() + $(this).innerHeight() + 20 >= $(this)[0].scrollHeight) {
                if (hasMore && !$scope.loading) getMoreNotification();
            }
        })
    })
</script>
