$scope.searchBorrowSellRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu xuất bán hàng mượn",
    ajax: {
        url: "{!! route('borrowSellRequest.searchData') !!}",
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
    $scope.chooseBorrowSellRequest(obj.id);
});

$scope.chooseBorrowSellRequest = function(id) {
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/borrow_sell_requests/" + id + "/getDataForBorrowSell",
        success: function(response) {
            if (response.success) {
                $scope.form.parent = response.data;
            } else toastr.warning(response.message);
        }
    }, $scope);
};

$scope.str2Number = function (str) {
    return Number(str);
}
