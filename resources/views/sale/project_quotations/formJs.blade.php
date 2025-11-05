$scope.roles = @json(\App\Model\Common\Role::getForSelect());
$scope.products = [];
$scope.loading = {};
$scope.errors = {};
$scope.modalDiscountPercent = {};
$scope.departments = @json(\App\Model\Common\Department::getForSelect());

$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.searchProductForTab = function(tab) {
    $scope.current_tab = tab;
    $scope.searchProduct(tab);
}

$scope.addProduct = function(product) {
    let used = $scope.products.find(val => val.id == product.id);
    if (used) {
        $scope.current_tab.addProduct(used);
        toastr.success('Thêm thành công');
        $scope.$applyAsync();
		$scope.updateStock($scope.current_tab);
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer ? $scope.form.customer.id : null,
        };
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            data: data,
            success: function(response) {
                if (response.success) {
                    $scope.current_tab.addProduct(response.data);
                    $scope.products.push(response.data);
                    toastr.success('Thêm thành công');
                    $scope.updateStock($scope.current_tab);
                }
            }
        }, $scope);
    }
};

$scope.sortableOptions = {
    update: function(e, ui) {
    },
    axis: 'x'
};

$scope.parseNumberString = parseNumberString;

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    $scope.updateStock($scope.form);
}

$scope.updateStock = function(tab) {
    if (!tab.products || !tab.products.length) return;
    if (!tab.stock_query) {
        tab.products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
            val.join_qty = 0;
        })
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            customer_id: tab.parent.customer ? tab.parent.customer.id : null,
            products: tab.products.map(val => ({
                product_id: val.product_id,
            }))
        };
        let query = tab.stock_query.split("-");
        data[query[0]] = query[1];
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    tab.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            },
        }, $scope);
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.joinStockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    tab.updateJoinStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            },
        }, $scope);
    }
}

$scope.addAccessoriesModal = function(product) {
    $scope.accessory_product = product;
    $('#accessoriesModal').modal('show');
    $scope.loadingAccessories = true;
    $.ajax({
        type: 'GET',
        url: "/admin/products/" + product.product_id + '/getAccessories',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        success: function(response) {
            if (response.success) {
                product.accessories = response.data;
            } else {
                toastr.warning(response.message);
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingAccessories = false;
            $scope.$apply();
        }
    });
}

$scope.addAccessories = function(a) {
    if (!a.quotation_qty) return;
    let tab = $scope.accessory_product.parent;
    tab.addProduct(a, a.quotation_qty);
    toastr.success('Thêm thành công');
    $scope.updateStock($scope.tab);
}

$scope.updateAllStock = function(form) {
    form.tabs.forEach(tab => {
        $scope.updateStock(tab);
    })
}

$scope.chooseQuotationTemplate = function(tab) {
    if (!tab.quotation_template_id) return;
    swal({
        title: "Nếu bạn chọn báo giá mẫu này, những sản phẩm hiện có sẽ bị thay thế bởi sản phẩm của báo giá mẫu.",
        text: "Bạn có chắc chắn muốn thực hiện?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            sendRequest({
                type: 'GET',
                url: `/admin/sale/quotation_templates/${tab.quotation_template_id}/getDataForUse`,
                success: function(response) {
                    if (response.success) {
                        tab.useQuotationTemplate(response.data);
                        toastr.success('Chọn thành công');
                        $scope.$applyAsync();
                    }
                }
            });
        }
    })
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt báo giá dự án'])

@include('partials.modals.js.searchContactJs')

@include('partials.modals.js.searchProductQuotationJs')

@include('partials.modals.js.DeliveryPlace')

@include('partials.modals.js.searchCustomerJs')

@include('partials.modals.js.createHamletJs')

@include('products.productClassifyJs')

tmpProductCallback = (response) => {
	if ($scope.current_tab) $scope.current_tab.addTmpProduct(response.data);
}

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('ProjectQuotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'template_quotation_name', title: "Tên báo giá mẫu"},
        {data: 'code', title: "Số báo giá"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'template_quotation_name', search_type: "text", placeholder: "Tên báo giá mẫu"},
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
        {
            data: 'type', search_type: "select", placeholder: "Kiểu báo giá",
            column_data: [{id: 'template', name: "Báo giá mẫu"}, {id: 'index', name: "Báo giá đã tạo"}]
        },
    ]
}, function(obj) {
    $scope.addQuotationParent(obj);
});

$scope.addQuotationParent = function(quotationData) {
    swal({
        title: "Nếu bạn chọn báo giá này, những sản phẩm hiện có trên màn hình sẽ bị thay thế bởi sản phẩm của báo giá này.",
        text: "Bạn có chắc chắn muốn dùng?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.chooseQuotation(quotationData);
            $scope.chooseQuotationModal.close();
        }
    })
};

$scope.chooseQuotation = function(quotationData, type = 'index') {
    sendRequest({
        type: "GET",
        url: `/admin/sale/project_quotations/${quotationData.id}/getDataForCopy`,
        success: function(response) {
            let quotation = response.data;
            quotation.parent = quotation;
            delete quotation.approve_comment;
            if(quotation.is_template) quotation.project_quotation_template_id = quotation.id;
            quotation.is_template = 0;
            if(type == 'template') quotation.is_template = 1;
            $scope.form = new ProjectQuotation(quotation, {scope: $scope});
            $scope.form.department_main = @json($department_main);
            $scope.form.departments_support = @json($departments_support);

            $scope.$applyAsync();
            $scope.form.tabs.forEach(tab => $scope.updateStock(tab));
        }
    })
}

$scope.open = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
    let value_discount =  Math.round($scope.modalDiscountPercent.value_after_extra * $scope.modalDiscountPercent._discount_percent / 100);
    $scope.modalDiscountPercent.value_discount = value_discount;
    $("#showModalDiscountPercent").modal('hide');
};

$(document).on('click', '.nav-quotation-detail .nav-link', function () {
    let href = $(this).attr('href');
    if ($(`${href} .nav-item`).length) {
        $(`${href} .nav-link:first`).addClass('active')
        $(`${href} .tab-pane:first`).addClass('active')
    }
})
