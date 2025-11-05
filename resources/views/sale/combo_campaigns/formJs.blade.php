$scope.categories = @json(\App\Model\Sale\ComboCategory::getForSelect());

$scope.addOption = function(o) {
    $scope.current_option = o;
    $scope.searchProductType = 'option';
}

$scope.addProduct = function(product) {
    if ($scope.searchProductType == 'product') {
        if ($scope.form.checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    } else {
        if ($scope.current_option.checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                if ($scope.searchProductType == 'product') $scope.form.addProduct(response.data);
                else $scope.current_option.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_tiet': getDetailValidate
}

function getProductValidate() {
    return ['products'];
}

function getDetailValidate() {
    return ['checkpoints'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.arrayInclude = arrayInclude;
