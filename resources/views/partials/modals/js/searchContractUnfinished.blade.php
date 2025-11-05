var listContractUnfinished;
$scope.search = {};

$scope.showContractUnfinishedModal = function(customer_id, contract_type) {
    $("#contractUnfinished").modal('show');
    $scope.searchContractUnfinished(customer_id, contract_type);
};

$scope.searchContractUnfinished = function (customer_id, contract_type) {
    if (!listContractUnfinished) {
        listContractUnfinished = $('#list-contract-unfinished').DataTable({
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: "{!! route('contract.getContractsUnfinished') !!}",
            data: function (d) {
                d.customer_id = customer_id;
                d.contract_type = contract_type;
                d.contract_code = $scope.search.contract_code;
            }
         },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, className: "text-center", title: "STT"},
            {data: 'code', orderable: false, title: "Số hợp đồng"},
            {data: 'total_after_vat', orderable: false, title: "Giá trị HĐ"},
            {data: 'employee_create', orderable: false, title: "Nhân viên"},
            {data: 'department', orderable: false, title: "Phòng ban"},
        ],
    });
    } else listContractUnfinished.draw();
}

$scope.resetSearchContractUnfinished = function(customer_id, contract_type) {
    $scope.search = {
        "contract_code": "",
    };

    $scope.searchContractUnfinished(customer_id, contract_type);
}
