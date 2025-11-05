$scope.updateStock = function(form) {
    if (!form.all_products || !form.all_products.length) return;
    {{-- if (!form.warehouse_id) {
        form.all_products.forEach(val => {
            val.in_stock = 0;
        })
    } else { --}}
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                warehouse_id: form.warehouse_id,
                products: form.all_products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id
                }))
            },
            success: function(response) {
                if (response.success) {
                    form.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    {{-- } --}}
}

$scope.addProduct = function(product) {
    if ($scope.form.products.find(val => val.product_id == product.id)) {
        toastr.warning('Hàng hóa đã tồn tại');
        return;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getDataForJoin`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
                $scope.updateStock($scope.form);
            } else toastr.warning(response.message);
        }
    }, $scope);
};

$scope.tabs = {
    'hang_hoa': getProductValidate,
}

function getProductValidate() {
    let qty = $scope.form.products.map((e, i) => 'products.' + i + '.qty');
    let unit_id = $scope.form.products.map((e, i) => 'products.' + i + '.unit_id');
    return [...qty, ...unit_id];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

@include('partials.modals.js.searchProductJs')
