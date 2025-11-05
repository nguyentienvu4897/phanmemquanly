@include('partials.modals.js.searchProductJs')
$scope.getFileName = getFileName;

$scope.addProduct = function(product) {
    if ($scope.form.products && $scope.form.products.find(val => val.id == product.id)) return toastr.warning('Hàng hóa đã được chọn');
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
                $scope.$applyAsync();
            }
        },
    });
};

$scope.searchQuotationTemplate = new BaseSearchModal({
    title: "Báo giá mẫu",
    ajax: {
        url: "{!! route('QuotationTemplate.searchData') !!}",
        data: function (d, context) {
            d.type = 1;
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'name', title: "Tên"},
        {data: 'updated_by', title: "Người sửa gần nhất"},
        {data: 'updated_at', title: "Ngày sửa"}
    ],
    search_columns: [
        {data: 'name', search_type: "text", placeholder: "Tên"},
        {
            data: 'updated_by', search_type: "select", placeholder: "Người sửa gần nhất",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.chooseQuotationTemplate(obj);
});

$scope.chooseQuotationTemplate = function(obj) {
    $scope.form.addQuotationTemplate(obj);
    $scope.$applyAsync();
    $scope.searchQuotationTemplate.close();
};
