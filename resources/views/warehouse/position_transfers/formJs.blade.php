var searchPositionType = 'export';
$scope.loading = {};
$scope.getFileName = getFileName;

$scope.printExpect = function() {
    let data = $scope.form.submit_data;
    $scope.loading.submit = true;
    $scope.$applyAsync();
    $.ajax({
        type: 'POST',
        url: "{{ route('positionTransfer.printExpect') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: data,
        success: function(response) {
            if (typeof response == 'object') {
                if (response.success) {
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            } else {
                let newWindow = window.open("", "Dự kiến điều chuyển", "");
                newWindow.document.write(response);
                newWindow.document.close();
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.submit = false;
            $scope.$applyAsync();
        }
    });
}

@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.selectPositionModalJs')
@include('partials.modals.js.selectImportLotModalJs')

$scope.choosePosition = function(obj, position) {
    if (searchPositionType == 'export') {
        if (obj.to_position && obj.to_position.id == position.id) {
            toastr.warning('Không thể xuất và nhập cùng một vị trí!');
        } else {
            obj.from_position = position;
            obj.import_lot = null;
            $("#searchPosition").modal('hide');
        }
    } else {
        if (obj.from_position && obj.from_position.id == position.id) {
            toastr.warning('Không thể xuất và nhập cùng một vị trí!');
        } else {
            obj.to_position = position;
            $("#searchPosition").modal('hide');
        }
    }
}

$scope.chooseImportLot = function(obj, import_lot) {
    if (!import_lot.unit_qty) {
        toastr.warning('Không có hàng hóa');
        return;
    }
    obj.import_lot = import_lot;
    $("#searchImportLot").modal('hide');
}

$scope.addProduct = function(product) {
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

$scope.getOptions = function() {
    return {
        warehouses: [$scope.form.warehouse_id],
        type: 'position_transfers'
    }
}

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

$scope.updateStock = function(form) {
    if (!form.data_to_get_stock || !form.data_to_get_stock.length) return;
    form.products.forEach(p => {
        if (p.import_lot) p.import_lot.qty = 0;
    })
    sendRequest({
        type: 'POST',
        url: "{{ route('warehouseInfo.lotStockOfProducts') }}",
        data: {
            details: form.data_to_get_stock
        },
        success: function(response) {
            if (response.success) {
                form.updateInStock(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}
