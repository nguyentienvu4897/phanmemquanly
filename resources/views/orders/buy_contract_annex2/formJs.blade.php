$scope.currencies = currencies;
$scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
$scope.provinces = @json(App\Model\Common\Province::getForSelect())

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/orders/buy_contract2/${$scope.form.buy_contract2_id}/product/${product.id}/getDataProduct`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        },
    }, $scope);
};

