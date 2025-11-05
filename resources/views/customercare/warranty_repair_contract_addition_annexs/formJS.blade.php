$scope.account_companies = @json(\App\Model\Common\CompanyAccount::getForSelect());
$scope.employees = EMPLOYEES;


$scope.type_text = function(type) {
    const TYPES = {
      'tp': 'Tân Phát',
      'tpc': 'Tân Phát CC',
      'ncck': 'Nhà cung cấp khác',
      'new': 'Nhà cung cấp khác'
    }
    return TYPES[type]
}

$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])

$scope.searchWrServiceQuotation = new BaseSearchModal({
    title: "Báo giá dich vụ",
    ajax: {
        url: "{!! route('WarrantyRepairServiceQuotations.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 2;
            d.customer_id = $scope.form.customer_id
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số báo giá"},
        {data: 'created_by', title: "Người lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {data: 'created_by', search_type: "select", placeholder: "Người lập",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.getDataQuotation(obj);
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
});

$scope.getDataQuotation = (obj) => {
    sendRequest({
        type: 'GET',
        url: `/admin/customer-care/warranty_repair_service_quotations/${obj.id}/getForServiceContract?annex=${{ $annex ?? '' }}`,
        success: function(response) {
            if (response.success) {
                $scope.form.wr_service_quotation_id = obj.id;
                $scope.form.wr_service_quotation_code = obj.code_raw;
                $scope.form.product_repairs = response.data.product_repairs;
                $scope.form.extend_products = response.data.extend_products;
                $scope.form.merchandises = response.data.merchandises;
                $scope.form.costs = response.data.costs;
            } else {
                toastr.warning(response.message);
            }
        },
    }, $scope);
}
