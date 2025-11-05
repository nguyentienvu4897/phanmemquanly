$scope.arrayInclude = arrayInclude;
$scope.loading = {};
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'thanh_vien': getMemberValidate,
}

function getProductValidate() {
    return ['products'];
}

function getMemberValidate() {
    let employee_id = $scope.form.members.map((e, i) => 'members.' + i + '.employee_id');
    let role_id = $scope.form.members.map((e, i) => 'members.' + i + '.role_id');
    return [...employee_id, ...role_id, 'members'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.getOptions = function() {
    return {
        warehouses: $scope.form.warehouses,
        type: 'has_stock',
        is_self_inventory: 1
    }
}

$scope.addProduct = function(product) {
    if ($scope.form.checkProductExist(product)) return toastr.warning('Hàng hóa đã được chọn');
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getDataForAccountingInventory`,
        data: {
            warehouses: $scope.form.warehouses,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.updateStock = function(form) {
    if (!form.data_to_get_stock || !form.data_to_get_stock.length) return;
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

$scope.getProductChecked = function () {
    return JSON.stringify($scope.form.products.map(val => val.product_id));
}
