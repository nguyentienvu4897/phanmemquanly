$scope.contracts = [];
$scope.orders = [];
$scope.products = [];
$scope.quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(3));
$scope.extend_product_index = null;
$scope.service_index = null;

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
    $scope.form.product_warrantys.push($scope.form.product_repairs[index]);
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

$scope.setCustomer = function(customer) {
    console.log(customer);
    $scope.form.customer = customer;
    if(customer.customer_type == 'Cá nhân') {
        $scope.form.customer.contact = {
            fullname: customer.fullname
        }
    } else {
        $scope.form.customer.contact = {};
    }
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_type = customer.customer_type
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;

    $scope.getListCustomerProducts();
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            let data = response.data;
            if ($scope.form.type_add_product == 'wr_product') {
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    unit_id: data.units[0].unit_id,
                    unit_name: data.units[0].name,
                    sell_price: data.base_price,
                    price: 0,
                    units: data.units,
                };
                $scope.object.choose_product_items.push(new ProductInformationProduct(productData, $scope.object));
            } else if ($scope.form.type_add_product == 'extend_product') {
                $scope.form.extend_products[$scope.extend_product_index].services[$scope.service_index].addProduct(response.data);
            }

            toastr.success('Thêm thành công');

        }
    }, $scope);
};

$scope.setCurrentItem = function(extend_product_index, index) {
    $scope.extend_product_index = extend_product_index;
    $scope.service_index = index;
}

$scope.type_text = function(type) {
    const TYPES = {
      'tp': 'Tân Phát',
      'tpc': 'Tân Phát CC',
      'ncck': 'Nhà cung cấp khác',
      'new': 'Nhà cung cấp khác'
    }
    return TYPES[type]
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

$scope.inputSerial = (index) => {
    $scope.form.extend_products[index].add_serial = !$scope.form.extend_products[index].add_serial;
    console.log($scope.form.extend_products[index].add_serial)
    $scope.form.extend_products[index].serial_id = '';
    $scope.$applyAsync();
}

$scope.chooseSerial = (index) => {
    $scope.form.extend_products[index].add_serial = !$scope.form.extend_products[index].add_serial;
    console.log($scope.form.extend_products[index].add_serial)
    $scope.form.extend_products[index].serial = '';
    $scope.$applyAsync();
}

@include('partials.modals.js.searchProductQuotationJs')
