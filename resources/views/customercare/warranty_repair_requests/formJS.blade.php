$scope.contracts = [];
$scope.orders = [];
$scope.products = [];
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.nations = @json(App\Model\Common\Nation::getForSelect());
$scope.ignoreCustomerRegister = true;
$scope.total_product_items = 0;
$scope.per_page_product = 10;
$scope.current = {page: 1, page_product: 1};
$scope.formSearchProduct = '';

$scope.setCustomer = function(customer) {
    console.log(customer);
    $scope.form.customer = customer;
    if(customer.customer_type == 'Cá nhân' || customer.customer_type == 1) {
        $scope.form.customer.contact = {
            fullname: customer.fullname,
            phones: customer.mobile
        }
        $scope.form.customer_type_name = 'Cá nhân'
    }else {
        $scope.form.customer.contact = {};
        $scope.form.customer_type_name = 'Tổ chức'
    }
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;
    $scope.form.customer_code = customer.code;

    $scope.getListCustomerProducts(1);
    $scope.form.products = [];
}

@include('partials.modals.js.searchEmployeeJs')
@include('partials.modals.js.searchContactJs')
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.DeliveryPlace')

$scope.clearListCustomerProduct = function() {
    $scope.formSearchProduct = '';
    $scope.$applyAsync();
    $scope.getListCustomerProducts(1);
}

$scope.getListCustomerProducts = function (page, reload = true, reset = true) {
    if (!$scope.form.customer_id) return;

    const url = "{{ route('customerManager.getListProductOfCustomer') }}";

    $.get(url, { customer_id: $scope.form.customer_id, current_page: page, per_page: $scope.per_page_product, product_name: $scope.formSearchProduct, reload: reload }, function(response) {
        if (response.success) {
            $scope.total_product_items = response.data.total;
            $scope.current.page_product = response.data.current_page;
            if(reset) {
                $scope.form.customer_products = response.data.data;
            } else {
                $scope.form.customer_products = [];
                for(let i = 0; i < response.data.data.length; i++) {
                    let check = true;
                    let exist_product = $scope.form.products.filter(val => response.data.data[i].product_id == val.product_id && response.data.data[i].type == val.type);
                    if (exist_product.length == response.data.data[i].qty) {
                        check = false;
                    }
                    {{-- for(let j = 0; j < $scope.form.products.length; j++) {
                        if(response.data.data[i].product_id == $scope.form.products[j].product_id && response.data.data[i].type == $scope.form.products[j].type) {
                            check = false;
                        }
                    } --}}
                    if(check) {
                        $scope.form.customer_products.push(response.data.data[i]);
                    }
                }
            }
            $scope.available_customer_products = $scope.form.customer_products;
            for(let j = 0; j < $scope.form.customer_products.length; j++) {
                $scope.form.customer_products[j].serial_names = $scope.form.customer_products[j].serials.map(obj => obj.serial).join(', ');
                let exist_product = $scope.form.products.filter(val => val.product_id == $scope.form.customer_products[j].product_id
                    && val.type == $scope.form.customer_products[j].type || val.product_id == $scope.form.customer_products[j].product_id
                    && val.type == $scope.form.customer_products[j].type && val.product_no_sale_name == $scope.form.customer_products[j].product_no_sale_name);
                if (exist_product.length >= $scope.form.customer_products[j].qty) {
                    $scope.form.customer_products.splice(j, 1);
                }
            }
            $scope.$apply();
        }
    });

}

$scope.pageChangedProductList = function () {
    $scope.getListCustomerProducts($scope.current.page_product, false);
};


$scope.chooseProduct = function(product, customer_product_index) {
    if (product.qty >= product.serials.length) {
        toastr.success('Thêm thành công.');
        $scope.form.products.push({...product, can_update: 1});
        let exist_product = $scope.form.products.filter(val => val.product_id == product.product_id && val.type == product.type || val.product_id == product.product_id && val.type == product.type && val.product_no_sale_name == product.product_no_sale_name);
        if (exist_product.length >= product.qty) {
            $scope.form.customer_products.splice(customer_product_index, 1);
        }
    } else {
        toastr.warning('Thêm số lượng cho thiết bị');
    }
}

$scope.removeProduct = function(product, product_index) {
    toastr.success('Xóa thành công.');
    $scope.form.products.splice(product_index, 1);
    let exist_product = $scope.form.products.filter(val => val.product_id == product.product_id && val.type == product.type || val.product_id == product.product_id && val.type == product.type && val.product_no_sale_name == product.product_no_sale_name);
    let exist_customer_product = $scope.form.customer_products.filter(val => val.product_id == product.product_id && val.type == product.type || val.product_id == product.product_id && val.type == product.type && val.product_no_sale_name == product.product_no_sale_name);
    if (product.qty - exist_product.length == 1 || exist_customer_product.length == 0) {
        $scope.form.customer_products.push(product);
    }
}

$scope.addNewProduct = function () {
    $scope.form.products.push({
        type: 'new',
        can_update: 1
    })
}

$(document).on('change', '.wr_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.products[index].file_name = filename;
    $scope.$applyAsync();
})

$scope.addQuantity = function(product) {
    $scope.product_customer = product;
    $scope.add_quantity = '';
    $scope.errors = '';
    $scope.$applyAsync();
    $("#addQuantity").modal('show');
}

$scope.updateQuantityProductCustomer = function() {
    $scope.loadingAll = true;
    let data = $scope.product_customer;
    delete data.device_errors;
    data.add_quantity = $scope.add_quantity;
    let url = "{{ route('customerManager.updateProductCustomer', ['id' => 'customerId']) }}";
    url = url.replace('customerId', $scope.form.customer.id);

    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#addQuantity').modal('hide')
                $scope.getListCustomerProducts(1);
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
                if(response.data) {
                    $('#addQuantity').modal('hide');
                    $scope.selectedProduct = response.data;
                    $scope.old_product.product_id = response.data.id;
                    $scope.old_product.qty = Number(response.add_quantity);
                    $scope.title_update_product = true;
                    $('#oldEquipment').modal('show')
                }
            }
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function () {
            $scope.loadingAll = false;
            $scope.$applyAsync();
        }
    });
}
