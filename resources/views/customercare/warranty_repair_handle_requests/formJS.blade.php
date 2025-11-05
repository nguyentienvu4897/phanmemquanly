$scope.products = [];
$scope.actions = WARRANTY_REPAIR_HANDLE_ACTION;

$scope.setCurrentIndexProduct = function (index) {
    $scope.productIndex = index;
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                let data = response.data;
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    brand_id: data.brand.id,
                    brand_name: data.brand.name,
                    model_id: data.model.id,
                    model_name: data.model.name,
                    product_type: data.product_type,
                    product_type_name: data.product_type_name,
                    device_errors: data.device_errors
                };
                $scope.form.products[$scope.productIndex] = {...$scope.form.products[$scope.productIndex], ...productData};
                $('.device_error_'+$scope.productIndex).select2();
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
}

$(document).on('change', '.product_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.products[index]._file_name = filename;
    $scope.$apply();
})

$scope.getSubmitData = function (status) {
    return {
        warranty_repair_request_id: $scope.form.wr_request_id,
        customer_id: $scope.form.customer_id,
        customer_name: $scope.form.customer_name,
        customer_mobile: $scope.form.customer_mobile,
        customer_address: $scope.form.customer_address,
        customer_contact_id: $scope.form.customer_contact_id,
        customer_contact_name: $scope.form.customer_contact_name,
        customer_contact_phones: $scope.form.customer_contact_phones,
        delivery_place: $scope.form.delivery_place,
        note: $scope.form.note,
        status,
        products: $scope.form.products
    }
}

$(document).on('change', '.wr_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.products[index].file_name = filename;
    $scope.$applyAsync();
})
