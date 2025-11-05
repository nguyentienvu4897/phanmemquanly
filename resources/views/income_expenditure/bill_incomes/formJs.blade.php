$scope.types = @json(\App\Model\IncomeExpenditure\BillIncomeRequest::type_for_select());
$scope.type_moneys = TYPE_MONEYS;
$scope.accounts = ACCOUNTS;
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.addBillIncomeRequest = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/income-expenditure/bill_income_requests/${obj.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.bill_income_request_id = response.data.id;
                $scope.form.bill_income_request = response.data;
                $scope.form.details = response.data.details;
                toastr.success('Thêm thành công!');
                $scope.$applyAsync();
            } else {
                toastr.success('Có lỗi xảy ra!');
            }
        }
    }, $scope);
};

$scope.chooseBillIncomeRequest = new BaseSearchModal({
    title: "Phiếu đề nghị thu",
    ajax: {
        url: "{!! route('bill_income_request.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 2;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu đề nghị"},
        {data: 'created_by', title: "Người lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu đề nghị thu"},
        {data: 'created_by', search_type: "select", placeholder: "Người lập",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.addBillIncomeRequest(obj);

});





