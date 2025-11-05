$scope.types = [
    {value: 1, name: 'Hợp đồng'},
    {value: 2, name: 'Đơn hàng'},
];

$scope.contractOptions = [
    {value: 1, name: 'Hợp đồng bán hàng'},
    {value: 3, name: 'Hợp đồng nguyên tắc'},
    {value: 'service', name: 'Hợp đồng dịch vụ'},
    {value: 4, name: 'Hợp đồng thanh lý'},
];

$scope.ordersOptions = [
    {value: 2, name: 'Đơn hàng thường'},
    {value: 5, name: 'Đơn hàng thanh lý'},
];

$scope.contracts = [];
$scope.orders = [];
$scope.products = [];

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    $scope.form.customer_type = customer.customer_type;
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
{{--    $scope.form.customer_mobile = customer.mobile;--}}
    $scope.form.customer_address = customer.address;
    $scope.phones = customer.mobile.split(", ");

    if($scope.form.customer.customer_type == 'Cá nhân' ) {
        $scope.phones = customer.mobile.split(", ");
    } else {
        $.ajax({
            type: 'GET',
            url: "{{ route('customer.getInfoContact') }}",
            headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                customer_id: $scope.form.customer.id,
            },
            success: function(response) {
                if (response.success) {
                    $scope.contactInfos = response.data;
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.getContracts();
}

@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')

$scope.showSearchProduct = function() {
    $scope.products = null;
    if(!$scope.form.customer_id) {
        toastr.error('Vui lòng chọn khách hàng');
    } else {
        $scope.searchProducts();
        $("#searchProductWarrantyNew").modal('show');
    }
};

$scope.chooseProduct = function(product) {
    console.log(product);
    sendRequest({
        type: 'GET',
        url: `/admin/customer-care/handover_acceptance_records/${product.handover_acceptance_record_product_serial_id}/getData`,
        success: function(response) {
            if (response.success) {
                const data = response.data;
                console.log(data);
                let exist = false;
                for(let i = 0; i < $scope.form.products.length; i++) {
                    if($scope.form.products[i].handover_acceptance_record_product_serial_id == data.handover_acceptance_record_product_serial_id) {
                        $scope.form.products[i] = data;
                        exist = true;
                    }
                }
                if(!exist) {
                    $scope.form.products.push(data);
                }
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
}

$scope.getContracts = function () {
    if (!$scope.searchProduct.type) return;
    let type, selector;
    if ($scope.searchProduct.type == 1) {
        type = $scope.searchProduct.contract_type;
        selector = 'search_contracts'
    } else {
        type = $scope.searchProduct.order_type;
        selector = 'search_orders'
    }

    const url = "{{ route('searchContract2') }}";

    $.get(url, { type, customer_id: $scope.form.customer_id }, function(response) {
        if (response.success) {
            if ($scope.searchProduct.type == 1) {

                $scope.contracts = response.data;
            } else {
                $scope.orders = response.data;
            }
            $scope.$apply();
            reinitSelect2(selector);
        }
    });
}

$scope.selectProduct = function (product) {
    const p = $scope.form.products.find(p => p.id === product.id);
    if (!p) {
        $scope.form.products.push(product)
        toastr.success('Thêm thành công.');
    } else {
        toastr.error('Hàng hóa đã tồn tại.');
    }
}
$scope.deleteProduct = function (product, index) {
    for(let i = 0; i < $scope.form.products.length; i++) {
        if($scope.form.products[i].handover_acceptance_record_product_serial_id == product.handover_acceptance_record_product_serial_id) {
            if($scope.form.products[i].recipe_products.length > 1) {
                $scope.form.products[i].recipe_products.splice(index, 1);
            } else {
                $scope.form.products.splice(i, 1);
            }
        }
    }
}

$scope.getSubmitData = function (status) {
    let products = [];
    for(let i = 0; i < $scope.form.products.length; i++) {
        const product = $scope.form.products[i];
        for(let j = 0; j < product.recipe_products.length; j++) {
            const recipe_product = product.recipe_products[j];
            const item = {
                base_product_id: product.base_product_id,
                handover_acceptance_record_product_serial_id: product.handover_acceptance_record_product_serial_id,
                product_id: recipe_product.product_id,
                product_name: recipe_product.product_name,
                product_code: recipe_product.product_code,
                model_name: recipe_product.model_name,
                serial_number: recipe_product.serial_number,
                contract_code: recipe_product.contract_code,
            }
            products.push(item);
        }
    }
    return {
        customer_id: $scope.form.customer_id,
        customer_name: $scope.form.customer_name,
        customer_mobile: $scope.form.customer_mobile,
        customer_address: $scope.form.customer_address,
        description: $scope.form.description,
        note: $scope.form.note,
        status,
        products: products
    }
}
