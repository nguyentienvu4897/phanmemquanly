$scope.customers = @json(App\Model\Sale\Customer::getForSelect());

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    $scope.form.customer_id = customer.id;
    $scope.form.customer_code = customer.code
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;
}

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    {{-- if (!form.warehouse_id) {
        form.products.forEach(val => {
            val.in_stock = 0;
        })
    } else { --}}
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                employee_id: form.created_by || DEFAULT_USER.id,
                warehouse_id: form.warehouse_id,
                products: form.products.map(val => ({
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

@include('partials.modals.js.searchProductJs')

$scope.getOptions = function() {
    return {
        type: 'has_stock'
    }
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
				$scope.updateStock($scope.form);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
    $scope.errors['attachments.' + index] = null;
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})
