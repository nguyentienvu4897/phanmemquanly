$scope.openModalCreateDeviceError = function (product) {
    Data.setProduct(product);
    $("#createDeviceError").modal('show');
}

$scope.$watch(function () { return Data.getDeviceError(); }, function (newValue, oldValue) {

    if (newValue !== oldValue) {
        let product = Data.getProduct();
        let productIndex = $scope.form.products.findIndex(val => val.id == product.id && val.product_no_sale_name == product.product_no_sale_name);
        let productIndexes = $scope.form.products.reduce((indexes, val, index) => {
            if (val.product_id == product.product_id && val.product_no_sale_name == product.product_no_sale_name) {
                indexes.push(index);
            }
            return indexes;
        }, []);

        if(!$scope.form.products[productIndex].device_error_id) {
            $scope.form.products[productIndex].device_error_id =  new Array();
            $scope.form.products[productIndex].device_error_id.push(newValue.id);
        }
        else {
            $scope.form.products[productIndex].device_error_id.push(newValue.id);
        }
        if (productIndexes.length){
            productIndexes.forEach(function(item) {
                $scope.form.products[item].device_errors.push(newValue);
            });
        }
        else {
            $scope.form.products[productIndex].device_errors.push(newValue);
        }

        setTimeout(() => {
            $(`.device_error_${productIndex}`).val($scope.form.products[productIndex].device_error_id).trigger('change');
        })
        {{-- $(`.device_error_${productIndex}`).select2(); --}}
    }
});
