$scope.searchServiceAccountingRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu hạch toán làm dịch vụ",
    ajax: {
        url: '{!! route('serviceAccountingRequest.searchData') !!}',
        data: function (d) {
            mergeSearch(d);
            d.type = "can_request_accounting";
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'created_at', title: "Ngày lập"},
        {data: 'code', title: "Mã"},
        {data: 'contractable', title: "Số hợp đồng"},
        {data: 'approver_id', title: "Người duyệt"},
        {data: 'approved_at', title: "Ngày duyệt"},
        {data: 'status', title: "Trạng thái"},
        {data: 'action', orderable: false, title: "Hành động"}
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã"},
        {data: 'contractable', search_type: "text", placeholder: "Số hợp đồng"},
        {
            data: 'status', search_type: "select", placeholder: "Trạng thái",
            column_data: @json(\App\Model\Sale\ServiceExportRequest::STATUSES)
        },
        {
            data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
            column_data: EMPLOYEES
        },
    ]
}, function(obj) {
    $scope.chooseServiceExportRequest(obj);
})

$scope.chooseServiceExportRequest = function(parent) {
    swal({
        title: "Nếu bạn thay đổi phiếu yêu cầu, các thông tin sẽ thay đổi theo!",
        text: "Bạn có chắc chắn muốn thay đổi?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.form.service_accounting_request_id = parent.id;
            getParentInfo();
            $scope.searchServiceAccountingRequest.close();
            $scope.$applyAsync();
        }
    })
};

function getParentInfo() {
    if (!$scope.form.service_accounting_request_id) return;
    sendRequest({
        type: 'GET',
        url: "/admin/sale/service-accounting-requests/" + $scope.form.service_accounting_request_id + "/getDataForServiceAccounting",
        success: function (response) {
            if (response.success) {
                const data = response.data;
                $scope.form.type = data.type;
                $scope.form.service_accounting_request_code = data.code;
                $scope.form.contractable = data.contractable;
console.log(data.contractable);
console.log(data.revenue_costs);
                $scope.form.contractable_type = data.contractable_type;
                $scope.form.items = data.items;
                $scope.form.revenue_costs = data.revenue_costs;
            }
        }
    }, $scope);
}
