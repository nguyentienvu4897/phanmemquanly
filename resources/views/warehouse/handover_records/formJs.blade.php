$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
    let inputId = `#document${$scope.addition_attachments.length-1}`;
    $timeout(function () {
        $(inputId).trigger('click')
    }, 100)
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.valid_approve_document', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$scope.chooseRequest = function(id) {
    sendRequest({
        type: 'GET',
        url: `/admin/warehouse/warehouse_exports/${id}/getDataForHandoverRecord`,
        success: function(response) {
            if (response.success) {
                $scope.form.addWarehouseExport(response.data);
            } else {
                toastr.error(response.message);
            }
        }
    }, $scope);

};

$scope.searchWarehouseExport = new BaseSearchModal({
    title: "Phiếu xuất kho",
    ajax: {
        url: "{!! route('warehouseExport.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'handover_records';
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

@include('partials.modals.js.searchEmployeeJs')

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
});

$(document).on('change', '.attachments', function (e) {
    $scope.form.attachment = e.target.files[0];
    $scope.$apply();
})
