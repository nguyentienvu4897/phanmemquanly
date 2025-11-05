$scope.arrayInclude = arrayInclude;
$scope.loading = {};
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
$scope.employees = @json(\App\Employee::getAll());
$scope.getFileName = getFileName;
$scope.tabs = {
    'hang_hoa': getProductValidate,
    'thanh_vien': getMemberValidate,
}

function getProductValidate() {
    return ['products'];
}

function getMemberValidate() {
    let employeeValidate = $scope.form.employees.map((e, i) => 'employees.' + i + '.employee_id');
    return [...employeeValidate, 'employees'];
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
        warehouse_id: $scope.form.warehouse_id,
        type: 'has_stock'
    }
}

$scope.addProduct = function(product) {
    if ($scope.form.checkProductExist(product)) return toastr.success('Hàng hóa đã được chọn');
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getDataForAccountingInventory`,
        data: {
            warehouse_id: $scope.form.warehouse_id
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
        url: "{{ route('product.getListDataForAccountingInventory') }}",
        data: {
            products: form.data_to_get_stock,
            warehouse_id: form.warehouse_id
        },
        success: function(response) {
            if (response.success) {
                form.products = response.data;
                console.log(form.products);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}
