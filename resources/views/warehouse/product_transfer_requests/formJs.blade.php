$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.getFileName = getFileName;

$scope.addProduct = function (product) {
    let exist = $scope.form.products.find(val => val.product_id == product.id);
    if (exist) toastr.warning('Hàng hóa đã được chọn!');
    else {
        let data = {
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
        };
        if ($scope.form.stock_query) {
            let query = $scope.form.stock_query.split("-");
            data[query[0]] = query[1];
        }
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            data: data,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProduct(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }
}

$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.setCustomer = function(customer) {
    $scope.current_customer.customer_name = customer.fullname;
    $scope.current_customer.customer_id = customer.id;
}

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.stock_query) {
        form.products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
            val.in_warehouse = 0;
        })
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            products: form.products.map(val => ({
                product_id: val.product_id,
            }))
        };
        let query = $scope.form.stock_query.split("-");
        data[query[0]] = query[1];
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    form.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

$scope.updatePrice = function(form) {
    if (!form.products || !form.products.length) return;
    sendRequest({
        type: 'POST',
        url: "{{ route('product.getPriceOfProducts') }}",
        data: {
            products: form.products.map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id,
            }))
        },
        success: function(response) {
            if (response.success) {
                form.updatePrice(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})
