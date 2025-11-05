$scope.loading = {};

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getDataForPriceAsking`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success(response.message);
            }
        }
    }, $scope);
};
