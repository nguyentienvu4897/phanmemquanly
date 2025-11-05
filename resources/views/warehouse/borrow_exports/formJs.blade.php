$scope.searchBorrowExportRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu xuất hàng mượn",
    ajax: {
        url: "{!! route('borrowExportRequest.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'accounting';
            d.status = 2;
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_by', orderable: false, title: "Người tạo"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        {
            data: 'created_by', search_type: "select", placeholder: "Người tạo",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.chooseBorrowExportRequest(obj.id);
});

$scope.chooseBorrowExportRequest = function(id) {
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/borrow_export_requests/" + id + "/getDataForBorrowExport",
        success: function(response) {
            if (response.success) {
                $scope.form.parent = response.data;
            } else toastr.warning(response.message);
        }
    }, $scope);
};
