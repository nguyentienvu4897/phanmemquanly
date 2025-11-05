{{--<script>--}}
$scope.transition_types = TRANSITION_TYPES;
$scope.getFileName = getFileName;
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

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Phiếu nhập kho hàng thừa thiếu",
    ajax: {
        url: "{!! route('warehouseImport.searchDataDiscrepancy') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'all';
            d.ids = @json($ids);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: 'Mã phiếu'},
        {data: 'supplier', title: 'Nhà cung cấp'},
        {data: 'created_at', title: 'Ngày lập'},
        {data: 'warehouse_import_request', orderable: false, title: 'Phiếu ĐNNK'},
        {data: 'requester', orderable: false, title: 'Người đề nghị'},
        {data: 'product_import_requester', orderable: false, title: 'Người yêu cầu'},
        {data: 'created_by', orderable: false, title: 'Người lập'},
    ],
    search_columns: [
        {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
    ]
}, function(obj) {
    let id = obj.id;
    $scope.addQuotationParent(id);
});

$scope.addQuotationParent = function(id) {
    sendRequest({
        type: 'GET',
        url: `/admin/warehouse/warehouse_imports/${id}/getInformationDiscrepancy`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form = new ExcShortageWarehouseImport(quotation, {mode:'create', scope: $scope});
                $('.select2').trigger('change');
                $scope.$applyAsync();
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
    });
};


$scope.choosePosition = function(obj, position) {
    if (obj.lot.checkExistPosition(position.id, obj)) {
        toastr.warning('Vị trí đã được chọn');
        return;
    }

    obj.position = position;

    if ($scope.form.same_location) {
        let products = [];
        $scope.form.products.forEach(p => {
            products.push({product_id: p.product_id, unit_id: p.unit_id});
        })
        $scope.positionArray;
        $scope.syncQtyPositionProducts(products, position);
    }

    $("#searchPosition").modal('hide');
}

$scope.getFileName = getFileName;

