$scope.types = @json(\App\Model\IncomeExpenditure\BillIncomeRequest::type_for_select());
$scope.type_moneys = TYPE_MONEYS;
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.accounts = ACCOUNTS;
$scope.company_accounts = COMPANY_ACCOUNTS;
$scope.banks = @json(\App\Model\Common\CompanyAccount::bank_for_select());
console.log($scope.banks);
console.log($scope.company_accounts);
$scope.addDetail = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/contracts/${obj.id}/getDataForBillIncomeRequest`,
        success: function(response) {
            if (response.success) {
                $scope.form.addDetail(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};
$scope.openModalSearchContract = () => {
    if (!$scope.form.customer_id) {
        toastr.warning('Chưa chọn khách hàng');
    } else {
        $scope.showModalChooseContract.open();
    }
}
$scope.showModalChooseContract = new BaseSearchModal({
    title: "Đơn hàng/Hợp đồng",
    ajax: {
        url: "{!! route('contract.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 6;
            d.customer = $scope.form.customer_id;
            d.has_dept = 1;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số đơn hàng/Hợp đồng"},
        {data: 'created_at', title: "Ngày lập"},
        {data: 'payed_cost', title: "Giá trị hợp đồng"},
        {data: 'dept_after_income_money', title: "Số tiền còn nợ"}
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
    ]
}, function(obj) {
    $scope.addDetail(obj);
});

$scope.chooseCustomer = new BaseSearchModal({
    title: "Khách hàng",
    ajax: {
        url: "{!! route('searchCustomer') !!}",
        data: function (d, context) {
            DATATABLE.mergeSearch(d, context);
            d.type = 'all';
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã khách hàng"},
        {data: 'fullname', title: "Tên khách hàng"},
        {data: 'customer_type', title: "Loại khách hàng"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã khách hàng"},
        {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng"},
    ]
},
function(obj) {
    $scope.form.customer_id = obj.id;
    $scope.form.customer_name = obj.code +' - '+ obj.fullname;
    $scope.$applyAsync();
    toastr.success('Thêm khách hàng thành công!');
});





