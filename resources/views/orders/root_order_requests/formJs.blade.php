{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = true;
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.origins = @json(\App\Model\Product\Origin::getForSelect());
$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
$scope.barcodes =  @json(\App\Model\Product\Barcode::getForSelect());
$scope.type_order_requests = @json(App\Model\Order\RootOrderRequest::getTypeOrderRequest());
$scope.companies = @json(App\Model\Common\Company::getForSelect());
$scope.cates = cates;
$scope.search = {
    name: "",
    code: "",
    model: "",
    product_type: "",
    product_cate: "",
    brand_id: "",
    group_id: "",
    origin_id: "",
    scope_id: "",
    chapter_id: "",
    job_group_id: "",
    job_cluster_id: "",
    barcode: ""
};

var searchProductTable;

$scope.searchProduct = function() {
    if (!$scope.form.brand_id) return;
    $("#searchProduct").modal('show');
    $scope.resetSearchProduct();
};

$scope.submitSearch = function() {
    if (!searchProductTable) {
        searchProductTable = $('#search-product-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('searchProduct2') !!}",
                data: function (d) {
                    d.name = $scope.search.name;
                    d.code = $scope.search.code;
                    d.model = $scope.search.model;
                    d.product_type = $scope.search.product_type;
                    d.brand_id = $scope.form.brand_id;
                    d.group_id = $scope.search.group_id;
                    d.origin_id = $scope.search.origin_id;

                    if($scope.form.products[0]) {
                        d.manufacture_id = $scope.form.products[0].manufacture ? $scope.form.products[0].manufacture.id : $scope.form.manufacture_id ;
                    } else { d.manufacture_id = $scope.search.manufacture_id;}

                    d.product_cate = $scope.search.product_cate;
                    d.scope_id = $scope.search.scope_id;
                    d.chapter_id = $scope.search.chapter_id;
                    d.job_group_id = $scope.search.job_group_id;
                    d.job_cluster_id = $scope.search.job_cluster_id;
                    d.barcode = $scope.search.barcode;
                    d.check_in_stock = $scope.search.check_in_stock;
                    d.query_stock = 1;

                    if ($scope.form.stock_query) {
                    let query = $scope.form.stock_query.split("-");
                    if(query[0] == 'warehouse_group_id') { d.warehouse_group_id = query[1];} else if(query[0] == 'warehouse_id') { d.warehouse_id = query[1];}
                    }

                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'avatar', orderable: false},
                {data: 'name', className: "product-name"},
                {
                data: 'model',
                orderable: false,
                render: function(data) {
                     return data.name;
                    }
                },
                {data: 'code'},
                {
                    data: 'all_barcodes',
                    orderable: false,
                },

                {
                    data: 'group',
                    orderable: false,
                    render: function(data) {
                        return data.name;
                    }
                },
                {data: 'note'},

                {
                    data: 'product_cate',
                    orderable: false,
                },
                {data: 'display_in_stock', orderable: false},
                {data: 'display_in_stock_2', orderable: false},
            ],
        });
    } else searchProductTable.draw();
};

$scope.addProduct = function (product) {
    let exist = $scope.form.products.find(val => val.product_id == product.id);
    if (exist) toastr.warning('Hàng hóa đã được chọn!');
    else if (product.brand_id != $scope.form.brand_id) toastr.warning('Hàng hóa không cùng thương hiệu!');
    else {
        let data = {
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
            recipe: 1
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
                    $scope.form.manufacture_id = response.data.manufacture.id;
                    $scope.form.manufacture_name = response.data.manufacture.name;
                    if (!$scope.form.products.length) $scope.getDeputy();
                    $scope.form.addProduct(response.data);
                    $scope.submitSearch();

                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }
}

$scope.resetSearchProduct = function() {
    $scope.search = {
        name: "",
        code: "",
        model: "",
        product_type: "",
        product_cate: "",
        brand_id: "",
        group_id: "",
        origin_id: "",
        scope_id: "",
        chapter_id: "",
        job_group_id: "",
        job_cluster_id: "",
        barcode: ""
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
}

$('#search-product-table tbody').on('click', 'tr', function () {
    var product = searchProductTable.row($(this)).data();
    if (!product) return;
    $scope.addProduct(product);
});

$(document).on('focusin', '.product-fancy', function() {
    $("a.fancybox", this).fancybox();
})

let groupClassify =  @json(\App\Model\Product\ProductGroupClassify::getForSelect());
$scope.availableGroup = function(obj) {
    if (!obj.scope_id && !obj.chapter_id && !obj.job_group_id && !obj.job_cluster_id) return $scope.groups;
    let classify = groupClassify;
    if (obj.scope_id) {
        classify = classify.filter(val => val.scope_id == obj.scope_id);
    }
    if (obj.chapter_id) {
        classify = classify.filter(val => val.chapter_id == obj.chapter_id);
    }
    if (obj.job_group_id) {
        classify = classify.filter(val => val.job_group_id == obj.job_group_id);
    }
    if (obj.job_cluster_id) {
        classify = classify.filter(val => val.job_cluster_id == obj.job_cluster_id);
    }
    let group_ids = classify.map(val => val.group_id);
    return $scope.groups.filter(val => arrayInclude(group_ids, val.id));
}

@include('products.productClassifyJs')
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.searchEmployeeJs')

$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.setCustomer = function(customer) {
    // check xem khách hàng đã tồn tại trong hàng hóa chưa
    let status = true;
    $scope.current_customer.parent.customers.forEach(function (object) {
        if (object == $scope.current_customer) {
            return;
        };
        if (customer.id == object.customer_id) {
            status = false;
        }
    });
    if (!status) {
        toastr.warning('Khách hàng đã tồn tại trong hàng hóa');
        return false;
    }
    let customer_old_id = $scope.current_customer.customer_id;
    $scope.current_customer.customer_name = customer.fullname;
    $scope.current_customer.customer_code = customer.code;
    $scope.current_customer.customer_id = customer.id;
    $scope.applyAllCustomers(customer_old_id);
}

$scope.applyAllCustomers = function (customer_old_id) {
    // nếu sửa khách hàng ở hàng hóa có check áp dụng tất cả
    if ($scope.current_customer.apply_all) {
        // cập nhật lại khách hàng ở các hàng hóa trừ hàng hóa đâu tiên
        $scope.form.products.forEach(function (product, index) {
            if (index != 0) { // bỏ qua hàng hóa đầu tiên
                product.customers.forEach(function (customer) {
                    if (customer.customer_id == customer_old_id) {
                        customer.customer_id = $scope.current_customer.customer_id;
                        customer.customer_name = $scope.current_customer.customer_name;
                        customer.customer_code = $scope.current_customer.customer_code;
                        customer.request_qty = $scope.current_customer.request_qty;
                        customer.date_needed = $scope.current_customer.date_needed;
                        customer.customer_copy_id = $scope.current_customer.customer_id;
                    }
                });
            }
        })
    } else { // nếu sửa khách hàng không có check áp dụng tất cả
        if ($scope.current_customer.customer_copy_id) {
            // tìm khách hàng gốc để bỏ check
            let objIndex = $scope.form.products[0]?.customers.findIndex(val => val.customer_id == $scope.current_customer.customer_copy_id);
            let customer = objIndex != -1 ? $scope.form.products[0]?.customers[objIndex] : null;
            if (customer && customer.apply_all) {
                customer.apply_all = false;
            }
        }
    }
}


$scope.$on('employeeApprove', function(event, data) {
    if (data.type == 'Duyệt yêu cầu đặt hàng') $scope.form.department_approver = data;
    else $scope.form.approver = data;
});

var searchEmployeeType = 'Tổng hợp đặt hàng';
var searchEmployeeLevel = 1;

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

{{--$scope.notifications = @json($notifications);--}}
{{--if (!$scope.notifications.find(val => val.id == $scope.form.order_notification2_id)) $scope.form.order_notification2_id = '';--}}
{{--$scope.setNotification = function() {--}}
{{--    let notification = $scope.notifications.find(val => val.id == $scope.form.order_notification2_id);--}}
{{--    $scope.form.notification = notification;--}}
{{--    if (notification) {--}}
{{--        if ($scope.form.brand_id != notification.brand_id) {--}}
{{--            $scope.form.brand_id = notification.brand_id;--}}
{{--        }--}}
{{--    } else $scope.form.brand_id = '';--}}
{{--    $scope.form.approver = notification ? notification.employee_create : {};--}}
{{--    setTimeout(() => {--}}
{{--        $('.select2').trigger('change');--}}
{{--    });--}}
{{--}--}}

{{--$scope.validNotifications = function() {--}}
{{--    if (!$scope.form.brand_id) return $scope.notifications;--}}
{{--    return $scope.notifications.filter(val => val.brand_id == $scope.form.brand_id);--}}
{{--}--}}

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
                unit_id: val.unit_id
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

$scope.showRecipe = function(product) {
    $scope.show_recipe = product;
    $('#recipeModal').modal('show');
    if (!product.recipes) {
        $scope.loading.recipe = true;
        $.ajax({
            type: 'GET',
            url: "/admin/products/" + product.product_id + "/getRecipe",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    product.recipes = response.data;
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.recipe = false;
                $scope.$apply();
            }
        });
    }
}

$scope.addByRecipe = function(product) {
    let index = $scope.form.products.findIndex(val => val == product);
    let root_customers = product.customers;
    if (index > -1) $scope.form.removeProduct(index);

    product.recipes.forEach(r => {
        let objIndex = $scope.form.products.findIndex(val => val.product_id == r.product_id);

        if (objIndex == -1) { // neu khong ton tai ma hang thi them moi vao list hang hoa
            let splited = [];
            splited.push({
                product_id: product.product_id,
                product_name: product.product_name,
                product_code: product.code,
                request_qty: product.request_qty * r.qty,
            })
            r.customers = root_customers.map(c => {
                return {...c.submit_data, request_qty: c.request_qty * r.qty, customer_name: c.customer_name};
            });
            r.is_split = 1;
            r.type_order_request = product.type_order_request;
            r.notification_orderable_id = product.notification_orderable_id;
            r.splited = splited;
            r.order_company_request_qty = product.order_company_request_qty * r.qty;
            r.order_company_qty = product.order_company_request_qty * r.qty;
            r.order_company = product.order_company;
            $scope.form.addProduct(r);

        } else {
            let exists_product = $scope.form.products[objIndex];
            exists_product.is_split = 1;
            if (!exists_product.splited) {
                exists_product.splited = [];
            }
            exists_product.splited.push({
                product_id: product.product_id,
                product_name: product.product_name,
                product_code: product.code,
                request_qty: product.request_qty * r.qty
            });
            exists_product.order_company_request_qty += product.order_company_request_qty * r.qty;
            exists_product.order_company_qty += product.order_company_request_qty * r.qty;
            exists_product.order_company = product.order_company;
            root_customers.forEach(c => {
                let exists_customer_index = exists_product.customers.findIndex(val => val.customer_id == c.customer_id);
                if (exists_customer_index == -1) {
                    c.request_qty = c.request_qty * r.qty;
                    exists_product._customers.push(c);
                } else {
                    let exists_customer = exists_product.customers[exists_customer_index];
                    exists_customer.request_qty += c.request_qty * r.qty;
                }
            });
        }
    })
    $scope.updateStock($scope.form);
}

$scope.getDeputy = function() {
    if (!$scope.form.manufacture_id) return;
    if (!$scope.form.send_company_id) return;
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
