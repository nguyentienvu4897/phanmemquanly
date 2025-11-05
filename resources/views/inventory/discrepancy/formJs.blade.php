{{--<script>--}}
$scope.transition_types = TRANSITION_TYPES;
$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.tabs = {
    'template_supplier': ['template_supplier'],
    'template_insurance': ['template_insurance'],
    'hang_hoa': ['supplier_request', 'insurance_request'],
    'xu_ly': ['insurance_process', 'supplier_process'],
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key_error in $scope.errors) {
        for (let key_check in $scope.tabs[tab]) {
            if (key_error.includes($scope.tabs[tab][key_check])) return true;
        }
    }
    return false;
}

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
    title: "Phiếu báo hàng thừa thiếu nhập kho",
    ajax: {
        url: "{!! route('warehouseImport.excShortage.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'all';
            d.status = 2;
            d.shrtg_qty = true;
            d.ids = @json($ids);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
        {data: 'code', title: 'Số phiếu'},
        {data: 'warehouse_import_code', title: 'Phiếu nhập kho'},
        {data: 'product_import_request_code', title: 'Yêu cầu nhập'},
        {data: 'supplier', title: 'Nhà cung cấp'},
        {data: 'inland_buy_contract_new_code', title: 'Số hợp đồng'},
    ],
    search_columns: [
        {data: 'warehouse_import_code', search_type: "text", placeholder: "Phiếu nhập kho"},
        {data: 'code', search_type: "text", placeholder: "Số phiếu"},
        {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
    ]
}, function(obj) {
    let id = obj.id;
    $scope.addQuotationParent(id);
});

$scope.addQuotationParent = function(id) {
    sendRequest({
        type: 'GET',
        url: `/admin/inventory/discrepancy/${id}/getInformationExcShortage`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form = new InventoryDiscrepancyHandlingImport(quotation, {mode:'create', scope: $scope});
                $('.select2').trigger('change');
                toastr.success("Thêm thành công");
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

