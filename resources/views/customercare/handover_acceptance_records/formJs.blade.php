$scope.searchAllContract = new BaseSearchModal({
    title: "Hợp đồng/Đơn hàng",
    ajax: {
        url: "{!! route('searchFirmContract') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'handover_record';
            if (!d.contract_type) d.contract_type = 1;
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'contract_type', title: "Loại hợp đồng"},
        {data: 'contract_code', title: "Số hợp đồng"},
        {data: 'customer_id', orderable: false, title: "Khách hàng"},
        {data: 'payed_cost', title: "Tổng thanh toán"},
        {data: 'approved_date', title: "Ngày duyệt"},
        {data: 'approver', orderable: false, title: "Người duyệt"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
    ],
    in_modal: true
}, function(obj) {
    $scope.chooseServiceContract(obj);
})

$scope.chooseServiceContract = function(parent) {
    swal({
        title: "Nếu bạn thay đổi hợp đồng các thông tin hiện có sẽ bị thay thế!",
        text: "Bạn có chắc chắn muốn thay đổi?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.form.contractable_id = parent.id;
            $scope.form.contractable_type = parent.contract_costable_type;
            getParentInfo();
            $scope.searchAllContract.close();
            $scope.$applyAsync();
        }
    })
};

function getParentInfo() {
    if (!$scope.form.contractable_id) return;
    let url = '{{ route('handoverAcceptanceRecord.getDataForHandoverAcceptanceRecord') }}'
    let data = {contractable_id: $scope.form.contractable_id, contractable_type: $scope.form.contractable_type }
    sendRequest({
        type: 'GET',
        url,
        data,
        success: function (response) {
            if (response.success) {
                $scope.form.contractable = response.data;
                $scope.form.products = response.data.products;
                console.log($scope.form);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}
