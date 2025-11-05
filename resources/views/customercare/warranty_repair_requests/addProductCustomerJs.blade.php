
    $scope.ncck = {};
    $scope.old_product = {};
    $scope.suppliers = @json($suppliers);

    $scope.statusOptions = [
        {title: 'Còn tốt', value: 1},
        {title: 'Cần sửa chữa', value: 2},
        {title: 'Cần đại tu', value: 3},
    ];

    $scope.addExternalEquipment = function () {
        $scope.form = {};
        $scope.selectedProduct = null;
        $scope.selectedProductNoSale = null;
        $('#externalEquipment').modal('show')
    }

    $scope.addProduct = function (product) {
        if($scope.form.type_search == 'equivalent') {
            $scope.selectedProductEquivalent = product;
            $scope.ncck.product_id = product.id;
        } else {
            $scope.selectedProduct = product;
            $scope.ncck.product_id = product.id;
            $scope.old_product.product_id = product.id;
        }

        $('#searchProduct').modal('hide')
    }

    $scope.submitExternalEquipment = function () {
        $scope.loadingAll = true;
        let url;
        url = "{{ route('customerManager.addExternalEquipment', ['id' => 'customerId']) }}";
        url = url.replace('customerId', $scope.form.customer.id);

        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.ncck,
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    console.log(response.data)
                    console.log(response)
                    $('#externalEquipment').modal('hide')
// $scope.form.customer_products.push(response.data);

                    $scope.getListCustomerProducts(1);

                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function () {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function () {
                $scope.loadingAll = false;
                $scope.$applyAsync();
                $('#searchProduct').modal('hide')
            }
        });
    }


    $scope.submitOldEquipment = function () {
        $scope.loadingAll = true;
        let url;

        url = "{{ route('customerManager.addOldEquipment', ['id' => 'customerId']) }}";
        url = url.replace('customerId', $scope.form.customer.id);

        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.old_product,
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#oldEquipment').modal('hide')
                    $scope.getListCustomerProducts(1);
                } else {
                    $scope.errors2 = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function () {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function () {
                $scope.loadingAll = false;
                $scope.title_update_product = false;
                $scope.$applyAsync();
                $('#searchProduct').modal('hide')
            }
        });
    }

    $scope.openAddProductCustomer = function () {
        $("#addProductCustomer").modal('show');
    }


    $scope.chooseProductType = function (choose_product_type) {
        if (!choose_product_type) return;
        $("#addProductCustomer").modal('hide');

        $scope.resetInputProduct();

        if (choose_product_type == 2) {
            $("#externalEquipment").modal('show');
        } else {
            $scope.title_update_product = false;
            $('#oldEquipment').modal('show')
        }
    };

    $scope.resetInputProduct = function () {
        $scope.selectedProductEquivalent = null;
        $scope.selectedProduct = null;
        $scope.old_product = {};
        $scope.ncck = {};
        $scope.errors = null;
        $scope.errors2 = null;
        $('.select2-in-modal').trigger('change');

    }

    $scope.typeProducts = [{id: 1, value: "Thiết bị Tân Phát CC"}, {id: 2, value: "Thiết bị mua NCC khác"}];

    @include('partials.modals.js.searchProductJs');
