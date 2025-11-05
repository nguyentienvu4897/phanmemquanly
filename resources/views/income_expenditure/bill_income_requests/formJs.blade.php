$scope.types = @json(\App\Model\IncomeExpenditure\BillIncomeRequest::type_for_select());
$scope.type_moneys = TYPE_MONEYS;
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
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
        url: "{!! route('searchContract') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.customer = $scope.form.customer_id;
            d.has_dept = 1;
            d.type = 'create_bill';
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
                {id: 'firm', name: 'Hợp đồng hãng'},
                {id: 'opening_contract', name: 'Hợp đồng đầu kỳ'},
            ]
        },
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





