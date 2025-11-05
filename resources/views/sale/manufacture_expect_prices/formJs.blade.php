@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    if ($scope.form.except_products && $scope.form.except_products.find(val => val.id == product.id)) return toastr.warning('Hàng hóa đã được chọn');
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
