$scope.loading = {};

$scope.chooseRequest = function(id) {
    sendRequest({
        url: `/admin/warehouse/product_export_requests/${id}/getDataForInstallRequest`,
        type: 'GET',
        success: function(response) {
            if (response.success) {
                let conflict = $scope.form.checkConflict(response.data);
                if (!conflict.result) $scope.form.addRequest(response.data);
                else toastr.warning(conflict.reason);
            } else {
                toastr.warning(response.message);
            }
            $scope.$applyAsync();
        }
    })
};

$scope.searchProductExportRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu xuất hàng",
    ajax: {
        url: "{!! route('productExportRequest.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'install_request';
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
