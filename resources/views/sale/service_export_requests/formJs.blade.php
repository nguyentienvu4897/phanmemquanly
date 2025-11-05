$scope.searchAllContract = new BaseSearchModal({
    title: "Hợp đồng/Đơn hàng",
    ajax: {
        url: "{!! route('searchContract') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'has_revenue_costs';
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
        {
            data: 'contract_type', search_type: "select", placeholder: "Loại hợp đồng",
            column_data: [
                {id: 1, name: 'Hợp đồng'},

                {id: 2, name: 'Đơn hàng'},
                {id: 3, name: 'Hợp đồng nguyên tắc'},
                {id: 4, name: 'Hợp đồng thúc đẩy bán'},
                {id: 5, name: 'Đơn hàng thúc đẩy bán'},
                {id: 6, name: 'Phụ lục bổ sung'},
                {id: 7, name: 'Phụ lục HĐNT'},

                {id: 'services', name: 'Hợp đồng gói dịch vụ'},

                {id: 'projects', name: 'Hợp đồng dự án'},
{{--                {id: 'opening_contract', name: 'Hợp đồng đầu kỳ'},--}}
            ]
        },
        {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
    ],
    in_modal: true
}, function(obj) {
    $scope.chooseServiceContract(obj);
})

$scope.chooseServiceContract = function(parent) {
    swal({
        title: "Nếu bạn thay đổi hợp đồng các dịch vụ hiện có sẽ bị thay thế!",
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
    if ($scope.form.contractable_type.includes('ServiceContract')) {
        $scope.contractUrl = '{{ route('serviceContract.getDataForServiceExport', 'contractableId') }}';
    } else if($scope.form.contractable_type.includes('ProjectContract')) {
        $scope.contractUrl = '{{ route('projectContracts.getDataForServiceExport', 'contractableId') }}';
    } else if($scope.form.contractable_type.includes('FirmContract')) {
        $scope.contractUrl = '{{ route('firmContract.getDataForServiceExport', 'contractableId') }}';
    } else {
        $scope.contractUrl = '{{ route('contract.getDataForServiceExport', 'contractableId') }}';
    }
    let url = $scope.contractUrl.replace('contractableId', $scope.form.contractable_id)
    sendRequest({
        type: 'GET',
        url,
        success: function (response) {
            if (response.success) {
                $scope.form.contractable = response.data;
                $scope.form.items = response.data.items;
                $scope.form.costs = response.data.costs;
                $scope.form.revenue_costs = response.data.revenue_costs;
            }
        }
    }, $scope);
}
