$scope.type_moneys = TYPE_MONEYS;
$scope.types = @json(\App\Model\Customers\WarrantyPaymentRequest::type_for_select());
$scope.type_payments = @json(\App\Model\Customers\WarrantyPaymentRequest::type_payment_for_select());
$scope.accounts = ACCOUNTS;
$scope.employees = EMPLOYEES;
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.costs = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::cost_for_select());
$scope.type_contract_imports = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_contract_import_for_select());
$scope.departments = @json(\App\Model\Common\Department::getForSelect(true));
$scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
$scope.works = @json(\App\Model\Accounting\Work::getForEmployeeSelect());
$scope.addBillPaymentRequest = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/customer-care/warranty_payment_requests/${obj.id}/getData`,
        success: function(response) {
            console.log(response);
            if (response.success) {
                $scope.form.warranty_payment_request_id = response.data.id;
                $scope.form.warranty_payment_request_code = response.data.code;
                $scope.form.type = response.data.type;
                $scope.form.type_payment = response.data.type_payment;
                $scope.form.type_money_id = response.data.type_money_id;
                $scope.form.exchange_rate = response.data.exchange_rate;
                $scope.form.reason = response.data.reason;
                $scope.form.details = response.data.details;
                $scope.form.account_has = 2;
                $('#account_has').val(2).select2();
                toastr.success('Thêm thành công!');
                $scope.$applyAsync();
                console.log($scope.form);
            } else {
                toastr.success('Có lỗi xảy ra!');
            }
        }
    }, $scope);
};

$scope.changeType = () => {
    if ($scope.form.type == 4) {
        $scope.form.account_has = 2;
        $scope.form.type_money_id = 1;
        $('#account_has').val(2).select2();
    }
}

$scope.chooseWarrantyPaymentRequest = new BaseSearchModal({
    title: "Phiếu đề nghị chi",
    ajax: {
        url: "{!! route('warrantyPaymentRequest.searchData') !!}",
        data: function (d, context) {
            DATATABLE.mergeSearch(d, context);
            d.status = 3;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu đề nghị"},
        {data: 'created_by', title: "Người lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu đề nghị chi"},
        {data: 'created_by', search_type: "select", placeholder: "Người lập",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.addBillPaymentRequest(obj);

});





