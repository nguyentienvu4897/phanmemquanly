$scope.getFileName = getFileName;

$scope.chooseRequest = function(id) {
   sendRequest({
        type: 'GET',
        url: "/admin/warehouse/product_export_requests/" + id + "/getDataForBorrowExport",
        success: function(response) {
            if (response.success) {
                $scope.form.addRequest(response.data);
            } else toastr.warning(response.message);
        },
    }, $scope);
};

$scope.searchProductExportRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu xuất hàng",
    ajax: {
        url: "{!! route('productExportRequest.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'index';
            d.status = 5;
            d.borrow_status = 2;
            d.export_type = 3;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_by', title: "Người tạo"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        {
            data: 'created_by', search_type: "select", placeholder: "Người tạo",
            column_data: EMPLOYEES
        },
    ]
}, function(obj) {
    $scope.chooseRequest(obj.id);
})

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    if ($scope.form.products.find(val => val.product_id == product.id)) {
        toastr.warning('Hàng hóa đã tồn tại');
        return;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})
