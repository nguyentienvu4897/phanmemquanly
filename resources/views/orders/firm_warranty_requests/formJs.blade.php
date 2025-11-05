{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = true;
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.getFileName = getFileName;
$scope.companies = @json(\App\Model\Common\Company::getForSelect());
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());

$scope.addProduct = function (product) {
    if ($scope.form.type_add == 'item') {
        let exist = $scope.current_product.items.find(val => val.product_id == product.id);
        if (exist) toastr.warning('Hàng hóa đã được chọn!');
        else if (product.brand_id != $scope.form.brand_id) toastr.warning('Hàng hóa không cùng thương hiệu!');
        else {
            sendRequest({
                type: 'GET',
                url: `/admin/products/${product.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        $scope.current_product.addItem(response.data);
                        toastr.success('Thêm thành công');
                    }
                }
            }, $scope);
        }
    } else if ($scope.form.type_add == 'product') {
        if (product.brand_id != $scope.form.brand_id) toastr.warning('Hàng hóa không cùng thương hiệu!');
        else {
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
        }
    }

}



$scope.setCurrent = function(product) {
    $scope.current_product = product;
}

$scope.setCustomer = function(customer) {
    $scope.current_product.customer_name = customer.fullname;
    $scope.current_product.customer_code = customer.code;
    $scope.current_product.customer_id = customer.id;
}


$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

$(document).on('change', '.product_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.products[index]._file_name = filename;
    $scope.$apply();
})


$scope.getDeputy = function() {
    console.log($scope.form.manufacture_id )
    if (!$scope.form.manufacture_id || !$scope.form.send_company_id) return;

    sendRequest({
        type: "GET",
        url: "/admin/manufactures/" + $scope.form.manufacture_id + "/getDeputy",
        data: {
            company_id: $scope.form.send_company_id,
            manufacture_id: $scope.form.manufacture_id,
            brand_id: $scope.form.brand_id
        },
        success: function(response) {
            if (response.success) {
                if (!$scope.form.approver_id) {
                    $scope.form.approver = response.data;
                }
                $scope.form.buyer = response.data;
            }
        }
    }, $scope)
}


$(document).on('change', '.attachments', function (e) {
    let pIndex = $(this).data('pindex');
    let dIndex = $(this).data('dindex');
    let filename = e.target.files[0].name;
    $scope.form.products[pIndex].addition_attachments[dIndex].name = filename;
    $scope.$apply();
})

$(document).on('change', '.chooser', function(e) {
    let pIndex = $(this).data('index');
    Array.from(this.files).forEach(file => {
        let product = $scope.form.products[pIndex];
        product.addFile();
        let index = product.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${pIndex}${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})



@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchCustomerJs')

