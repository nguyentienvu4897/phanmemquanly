$scope.contracts = [];
$scope.orders = [];
$scope.products = [];
$scope.quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(3));
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.nations = @json(App\Model\Common\Nation::getForSelect());
$scope.ignoreCustomerRegister = true;
$scope.total_product_items = 0;
$scope.per_page_product = 10;
$scope.current = {page: 1, page_product: 1};
$scope.formSearchProduct = '';

$scope.changeFooter = function() {
    for(let i = 0; i < $scope.quotation_terms.length; i++) {
        if($scope.quotation_terms[i].id == $scope.form.quotation_term) {
            $scope.form.footer = $scope.quotation_terms[i].content
        }
    }
}

if($scope.quotation_terms.length > 0 && !$scope.form.quotation_term) {
    $scope.form.quotation_term = $scope.quotation_terms[0].id;
    $scope.changeFooter();
}
$scope.actions = WARRANTY_REPAIR_HANDLE_ACTION;
$scope.type_dos = [
    {
        id: 'repair',
        name: 'Sửa chữa'
    },
    {
        id: 'warranty',
        name: 'Bảo hành'
    }
]

$scope.changeRepairToWarranty = function(index) {
    for(let i = 0; i < $scope.form.product_repairs[index].choose_product_items.length; i++) {
        $scope.form.product_repairs[index].choose_product_items[i].discount_cost = $scope.form.product_repairs[index].choose_product_items[i].total_sell_price
    }
    for(let i = 0; i < $scope.form.product_repairs[index].choose_services.length; i++) {
        $scope.form.product_repairs[index].choose_services[i].discount_cost = $scope.form.product_repairs[index].choose_services[i].total_sell_price
    }
    $scope.form.product_repairs[index].discount_cost =  $scope.form.product_repairs[index].total_sell_engineering_work;
    $scope.form._product_warrantys.push($scope.form.product_repairs[index]);
    $scope.form.product_repairs.splice(index, 1)
}

$scope.changeWarrantyToRepair = function(index) {
    $scope.form.product_repairs.push($scope.form.product_warrantys[index]);
    $scope.form.product_warrantys.splice(index, 1);
    $scope.form.costs.forEach (val => {
        val.warranty_price = 0;
        val.free_price = 0;
    });
}

$scope.removeRepairProduct = function(index) {
    $scope.form.product_repairs.splice(index, 1)
}

$scope.setCurrentItem = function(extend_product_index, index) {
    $scope.extend_product_index = extend_product_index;
    $scope.service_index = index;
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                let data = response.data;
                if ($scope.form.type_add_product == 'merchandise') {
                    if (data.product_type == 'product') {
                        toastr.warning('Hàng hóa không được chọn loại Thiết bị');
                        return false;
                    }
                    let productData = {
                        product_id: data.product_id,
                        product_name: data.name,
                        product_code: data.code,
                        brand_id: data.brand.id,
                        brand_name: data.brand.name,
                        model_id: data.model.id,
                        model_name: data.model.name,
                        unit_id: data.units[0].unit_id,
                        unit_name: data.units[0].name,
                        units: data.units,
                        origin_name: data.origin.name,
                        origin_id: data.origin.id,
                        fancy_gallery: data.fancy_gallery,
                        qty: 0
                    };
                    $scope.form.addMerchandise(productData);
                } else if ($scope.form.type_add_product == 'extend_product') {
                    console.log(response.data);
                    $scope.form.extend_products[$scope.extend_product_index].services[$scope.service_index].addProduct(response.data);
                } else {
                    let productData = {
                        product_id: data.product_id,
                        product_name: data.name,
                        unit_id: data.units[0].unit_id,
                        unit_name: data.units[0].name,
                        units: data.units,
                        sell_price: data.units[0].prices[0].price,
                        price: 0
                    };
                    $scope.object.choose_product_items.push(new ProductInformationProduct(productData, $scope.object));
                }

                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
}

$scope.removeMerchandise = function (index) {
    $scope.form.merchandises.splice(index, 1);
}

$scope.setObjectCurrent = function (object) {
    $scope.object = object;
}

$scope.updateStock = function(form, type) {
    let _products = [];
    if (type == 'repair') {
        _products = $scope.form.product_repairs;
    } else if (type == 'warranty') {
        _products = $scope.form.product_warrantys;
    } else if (type == 'merchandise') {
        _products = $scope.form.merchandises;
    } else {
        _products = $scope.form.extend_products;
    }
    if (!_products || !_products.length) return;
    if (!form.stock_query) {
        if (type == 'repair') {
            $scope.form.product_repairs.forEach ( function (product_repair) {
                product_repair.in_stock = 0;
                product_repair.prepick_qty = 0;
                product_repair.in_warehouse = 0;
                product_repair.choose_product_items.forEach (function (product_item) {
                    product_item.in_stock = 0;
                    product_item.prepick_qty = 0;
                    product_item.in_warehouse = 0;
                })
            })
        } else if (type == 'warranty') {
            $scope.form.product_warrantys.forEach ( function (product_repair) {
                product_repair.in_stock = 0;
                product_repair.prepick_qty = 0;
                product_repair.in_warehouse = 0;
                product_repair.choose_product_items.forEach (function (product_item) {
                    product_item.in_stock = 0;
                    product_item.prepick_qty = 0;
                    product_item.in_warehouse = 0;
                })
            })
        } else if (type == 'merchandise') {
            $scope.form.merchandises.forEach ( function (merchandise) {
                merchandise.in_stock = 0;
                merchandise.prepick_qty = 0;
                merchandise.in_warehouse = 0;
            })
        } else {
            $scope.form.extend_products.forEach ( function (product_extend) {
                product_extend.in_stock = 0;
                product_extend.prepick_qty = 0;
                product_extend.in_warehouse = 0;
                product.services.forEach (function (service) {
                    service.products.forEach (function (product) {
                        product.in_stock = 0;
                        product.prepick_qty = 0;
                        product.in_warehouse = 0;
                    })

                })
            })
        }
    } else {
        let data_products = [];
        if (type == 'repair') {
            $scope.form.product_repairs.forEach ( function (product_repair) {
                data_products.push({product_id: product_repair.product_id});
                product_repair.choose_product_items.forEach (function (product_item) {
                    data_products.push({product_id: product_item.product_id});
                })
            })
        } else if (type == 'warranty') {
            $scope.form.product_warrantys.forEach ( function (product_repair) {
                data_products.push({product_id: product_repair.product_id});
                product_repair.choose_product_items.forEach (function (product_item) {
                    data_products.push({product_id: product_item.product_id});
                })
            })
        } else if (type == 'merchandise') {
            $scope.form.merchandises.forEach ( function (merchandise) {
                data_products.push({product_id: merchandise.product_id});
            })
        } else {
            $scope.form.extend_products.forEach ( function (product_extend) {
                data_products.push({product_id: product_extend.product_id});
                product.services.forEach (function (service) {
                    service.products.forEach (function (product) {
                        data_products.push({product_id: product.product_id});
                    })

                })
            })
        }

        let data = {
            employee_id: {{Auth::user()->id}},
            products: data_products
        };
        let query = $scope.form.stock_query.split("-");
        data[query[0]] = query[1];
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    form.updateInStock(response.data, type);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    if(customer.customer_type == 'Cá nhân' || customer.customer_type == 1) {
        $scope.form.customer.contact = {
            fullname: customer.fullname,
            phones: customer.mobile
        }
        $scope.form.customer_type_name = 'Cá nhân'
    } else {
        $scope.form.customer.contact = {};
        $scope.form.customer_type_name = 'Tổ chức'
    }
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;
    $scope.form.customer_code = customer.code;
    $scope.$apply();
}

$scope.addCustomerProduct = function() {
    $scope.getListCustomerProducts(1);
    $("#customerProductModal").modal('show');
}

$scope.addServiceCustomer = function() {
    $scope.form2 = {};
    $scope.form3 = {};
    $scope.errors2 = null;
    $scope.errors3 = null;
    $scope.selectedProductEquivalent = null;
    $scope.selectedProduct = null;
    $('#oldEquipment').modal('show')
}

$(document).on('focus', 'select.select2-modal-search-customer', function() {
    $(this).select2({
        dropdownParent: $('#customerProductModal .modal-content')
    }).select2('open');
})

$(document).on('focus', 'select.select2-in-modal', function() {
    $(this).select2({
        dropdownParent: $('#oldEquipment .modal-content')
    }).select2('open');
})

$scope.clearListCustomerProduct = function() {
    $scope.formSearchProduct = '';
    $scope.$applyAsync();
    $scope.getListCustomerProducts(1);
}

$scope.getListCustomerProducts = function (page = 1, reload = true, reset = true) {
    if (!$scope.form.customer_id) return;

    const url = "{{ route('customerManager.getListProductOfCustomer') }}";

    $.get(url, { customer_id: $scope.form.customer_id, current_page: page, per_page: $scope.per_page_product, product_name: $scope.formSearchProduct, reload: reload }, function(response) {
        if (response.success) {
            $scope.total_product_items = response.data.total;
            $scope.current.page_product = response.data.current_page;
            if(reset) {
                $scope.form.customer_products = response.data.data;
                $scope.form.products = [];
            } else {
                $scope.form.customer_products = [];
                for(let i = 0; i < response.data.data.length; i++) {
                    let check = true;
                    for(let j = 0; j < $scope.form.products.length; j++) {
                        if(response.data[i].product_id == $scope.form.products[j].product_id && response.data[i].type == $scope.form.products[j].type) {
                            check = false;
                        }
                    }
                    if(check) {
                        $scope.form.customer_products.push(response.data[i]);
                    }
                }
            }

            for(let j = 0; j < $scope.form.customer_products.length; j++) {
                $scope.form.customer_products[j].serial_names = $scope.form.customer_products[j].serials.map(obj => obj.serial).join(', ');
            }
            $scope.$applyAsync();
        }
    });
}

$scope.pageChangedProductList = function () {
    $scope.getListCustomerProducts($scope.current.page_product, false);
};

$scope.productCustomerName = function (product) {
    let device_errors = product.device_errors;
    delete product.services;
    delete product.units;
    $scope.loading = true;
    let url = "{{ route('warrantyRepairInformationRequest.repairProduct') }}";
    if (product.device_error_id && product.device_error_id.length) {
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(product),
            success: function(response) {
                if (response.success) {
                        let objects = response.data;
                        for(let i = 0; i < objects.length; i++) {
                            $scope.form.addCustomerService(objects[i]);
                        }
                        toastr.success('Thêm dịch vụ sửa chữa thành công');
                } else {
                    toastr.warning('Vui lòng chọn nguyên nhân lỗi');
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }
    else {
        toastr.warning('Vui lòng chọn nguyên nhân lỗi');
    }
}

@include('partials.modals.js.searchProductQuotationJs')
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchContactJs')
@include('partials.modals.js.searchServiceProductJs')

function createCombinedProduct(product) {
    return {
        product_id: product.product_id,
        product_name: product.product_name,
        product_no_sale_name: product.product_no_sale_name || '',
        type: product.type,
        serial: product.serial,
        serial_id: product.serial_id,
    };
}

$scope.checkValidateSerialProducts = function (data) {
    $scope.check_valid_serial = true;

    // Tạo mảng mới từ mảng ban đầu
    var new_arr_products = []
        .concat(data.product_repairs || [])
        .concat(data.extend_products || [])
        .concat(data.product_warrantys || [])
        .map(createCombinedProduct);

    new_arr_products.forEach(product => {
        if(product.serial != '' && product.serial_id == '') {
            var product_customer = $scope.form.customer_products.find(val=> val.product_id == product.product_id && val.product_name == product.product_name
            && (val.product_no_sale_name ? val.product_no_sale_name == product.product_no_sale_name : true) && val.type == product.type)
            if (product_customer) {
                var count_serial_is_null = product_customer.qty - product_customer.serials.length;
                // Lọc ra các phần tử có serial giống nhau
                var filter_new_arr_products = new_arr_products.filter(item =>
                    item.product_id == product.product_id &&
                    item.product_name == product.product_name &&
                    (item.product_no_sale_name ? item.product_no_sale_name == product.product_no_sale_name : true) &&
                    item.type == product.type
                );
                var uniqueSerials = [];
                var countUniqueSerials = 0;

                filter_new_arr_products.forEach(item => {
                    if (item.serial != '' && !uniqueSerials.includes(item.serial)) {
                        uniqueSerials.push(item.serial);
                        countUniqueSerials++;
                    }
                });

                if (countUniqueSerials > count_serial_is_null) {
                    $scope.check_valid_serial = false;
                    return $scope.check_valid_serial;
                }
            }
        }
    })
    return $scope.check_valid_serial;
}

$scope.checkValidateObject = function (data) {
    $scope.check_valid_obj = false;
    $scope.value_cost = false;
    data.costs.forEach(val => {
        if(val.price != 0) {
            $scope.value_cost = true;
            return;
        }
    })
    if (data.product_warrantys.length > 0 || data.product_repairs.length > 0 || data.extend_products.length > 0 || data.merchandises.length > 0 || $scope.value_cost) {
        $scope.check_valid_obj = true;
        return $scope.check_valid_obj;
    }
    return $scope.check_valid_obj;
}

$scope.addition_attachments = [];
$scope.getFileName = getFileName;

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
