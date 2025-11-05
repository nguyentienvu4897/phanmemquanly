{{-- <script> --}}
$scope.arrayInclude = arrayInclude;
$scope.loading = {};
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
$scope.acc_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());

$scope.changeWarehouse = () => {
    $scope.form.acc_warehouse_export_id = '';
    $scope.form.acc_warehouse_import_id = '';
    $scope.form.products = [];
    $scope.acc_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany()).filter(val => val.warehouse_id == $scope.form.warehouse_id);
    setTimeout(() => {
        $('.acc_warehouse').trigger('change');
    }, 1);

}

$scope.addProduct = function(product) {
    if ($scope.form.checkProductExist(product)) {
        return toastr.warning('Hàng hóa đã được chọn');
    }
    if (!$scope.form.warehouse_id) {
        toastr.warning('Chưa chọn kho vật lý');
        return;
    }
    if (!$scope.form.acc_warehouse_export_id) {
        toastr.warning('Chưa chọn kho xuất');
        return;
    }
    if (!$scope.form.acc_warehouse_import_id) {
        toastr.warning('Chưa chọn kho nhập');
        return;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/warehouse/product_transfers/${product.id}/getDataProduct`,
        data: {
            acc_warehouse_export_id: $scope.form.acc_warehouse_export_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
}

$scope.removeProduct = function (product) {
    let index = $scope.form.products.findIndex(val => val.product_id == product.product_id);
    if (index != -1) {
        $scope.form.removeProduct(index);
        $scope.$applyAsync();
    }

}

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    let data = {
        products: form.products.map(val => ({
            product_id: val.product_id,
            unit_id: val.unit_id
        })),
        accounting_warehouse_id: form.acc_warehouse_export_id
    };
    sendRequest({
        type: 'POST',
        url: "{{ route('productTransfer.stockOfProducts') }}",
        data: data,
        success: function(response) {
            if (response.success) {
                form.updateInStock(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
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

@include('partials.modals.js.searchProductJs')
