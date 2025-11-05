$scope.openModalCreateDeviceError = function (product) {
    Data.setProduct(product);
    $("#createDeviceError").modal('show');
}

$scope.$watch(function () { return Data.getDeviceError(); }, function (newValue, oldValue) {
    {{-- if (newValue !== oldValue) {
        let product = Data.getProduct();
        let productIndexes = [];
        for (let i = 0; i < $scope.form.customer_products.length; i++) {
            if ($scope.form.customer_products[i].product_id == product.product_id) {
                productIndexes.push(i);
            }
        }

        productIndexes.forEach(function(productIndex) {
            $scope.form.customer_products[productIndex].device_errors.push(newValue);
            $(`.device_error_${productIndex}`).select2();
        });
    } --}}

    if (newValue !== oldValue) {
        let product = Data.getProduct();
        let productIndex = $scope.form.customer_products.findIndex(val => val.id == product.id && val.product_no_sale_name == product.product_no_sale_name);
        let productIndexes = $scope.form.customer_products.reduce((indexes, val, index) => {
            if (val.product_id == product.product_id && val.product_no_sale_name == product.product_no_sale_name) {
                indexes.push(index);
            }
            return indexes;
        }, []);

        if(!$scope.form.customer_products[productIndex].device_error_id) {
            $scope.form.customer_products[productIndex].device_error_id =  new Array();
            $scope.form.customer_products[productIndex].device_error_id.push(newValue.id);
        }
        else {
            $scope.form.customer_products[productIndex].device_error_id.push(newValue.id);
        }
        if (productIndexes.length){
            productIndexes.forEach(function(item) {
                $scope.form.customer_products[item].device_errors.push(newValue);
            });
        }
        else {
            $scope.form.customer_products[productIndex].device_errors.push(newValue);
        }

        setTimeout(() => {
            $(`.device_error_${productIndex}`).val($scope.form.customer_products[productIndex].device_error_id).trigger('change');
        })
    }
});
