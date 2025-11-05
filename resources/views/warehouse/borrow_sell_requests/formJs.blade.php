$scope.chooseRequest = function(id) {
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/product_export_requests/" + id + "/getDataForBorrowSell",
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
            {{-- d.is_liquidation = $scope.is_liquidation; --}}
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

$scope.str2Number = function (str) {
    return Number(str);
}
