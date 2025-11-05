if ($scope.form_approve.status != 1 && !$scope.isBigBoss) {
    if (data.month_percent_request && Number(data.month_percent_request) !== Number(data.month_percent_regulation)) {
        $scope.errors = {month_percent_request: true}
        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất % hưởng hoa hồng theo tháng mới của bạn.');
        return false;
    } else if(data.after_commission_percent_request && Number(data.after_commission_percent_request) !== Number(data.after_commission_percent_regulation)) {
        $scope.errors = {after_commission_percent_request: true}
        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất % hưởng hoa hồng sau quyết toán mới của bạn.');
        return false;
    }
}

if ($scope.form_approve.status != 1 && $scope.isBigBoss && $scope.form_approve.department_main_regulation.change_approver) {
    if (data.month_percent_request === '' || data.month_percent_request == null) {
        $scope.errors = {month_percent_request: true}
        toastr.warning('Vui lòng nhập % hưởng hoa hồng theo tháng mới của bạn.');
        return false;
    } else if(data.after_commission_percent_request === '' || data.after_commission_percent_request == null) {
        $scope.errors = {after_commission_percent_request: true}
        toastr.warning('Vui lòng nhập % hưởng hoa hồng sau quyết toán mới của bạn.');
        return false;
    }
}

if (!data.department_main || !data.department_main.objectable_id) {
    toastr.warning('Vui lòng cài đặt quy chế phòng trước khi thực hiện hành động này.');
    return false;
}
