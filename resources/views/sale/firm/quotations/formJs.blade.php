$scope.roles = @json(\App\Model\Common\Role::getForSelect());
$scope.products = [];
$scope.loading = {};
$scope.errors = {};
$scope.modalDiscountPercent = {};
$scope.price_types = price_types;
$scope.listComboCategory = [];
$scope.searchComboCategory = {
   'name': '',
   'product_name': '',
   'product_code': '',
   'product_model': '',
}

$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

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

$scope.searchProductForTab = function(tab) {
    $scope.current_tab = tab;
    $scope.searchProduct(tab);
}

$scope.getListComboCategory = function(customer_id) {
    if(!customer_id) customer_id = $scope.form.customer.id
    sendRequest({
        type: 'GET',
        url: "/admin/sale/new_combo_categories/getListDataForUse",
        data: {
            employee_id: {{Auth::user()->id}},
            customer_id: customer_id,
            name: $scope.searchComboCategory.name,
            product_name: $scope.searchComboCategory.product_name,
            product_code: $scope.searchComboCategory.product_code,
            product_model: $scope.searchComboCategory.product_model,
            type: 'active'
        },
        success: function(response) {
            if (response.success) {
                $scope.listComboCategory = response.data
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.selectComboCategory = function(category) {
    sendRequest({
        type: 'GET',
        url: "/admin/sale/new_combo_categories/" + category.id + "/getDataForUse",
        data: {
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer ? $scope.form.customer.id : null
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addComboCategory(response.data);
                console.log(response.data)
                console.log($scope.form)
                toastr.success('Áp dụng thành công');
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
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
        if ($scope.form.stock_query_2) {
            let query = $scope.form.stock_query_2.split("-");

            data[query[0]] = query[1];
        }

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
    console.log(customer);
    $scope.form.customer = customer;
    $scope.updateStock($scope.form);
    $scope.getListComboCategory(customer.id);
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
            url: "{{ route('warehouseInfo.joinStockOfProductsByCompany') }}",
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

$scope.chooseProjectQuotationTemplate = function(quotation_template_id) {
    console.log(quotation_template_id)
    if (!quotation_template_id) return;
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
                type: "GET",
                url: `/admin/sale/project_quotations/${quotation_template_id}/getDataForCopy`,
                success: function(response) {
                    let quotation = response.data;
                    delete quotation.approve_comment;
                    quotation.project_quotation_template_id = quotation.id;
                    quotation.customer = $scope.form.customer;
                    quotation.customer_id = $scope.form.customer_id;
                    quotation.contact = $scope.form.contact;
                    quotation.customer_contact_id = $scope.form.customer_contact_id;
                    quotation.gara_name = $scope.form.gara_name;
                    quotation.delivery_place = $scope.form.delivery_place;
                    quotation.delivery_place_id = $scope.form.delivery_place_id;
                    quotation.delivery_ward = $scope.form.delivery_ward;
                    $scope.form = new FirmQuotation(quotation, {scope: $scope});

                    if($scope.form.quotation_term) {
                        $scope.form.footer = (quotation_terms.find(val => val.id == $scope.form.quotation_term) || {}).content;
                    } else{
                        $scope.form.footer = (quotation_terms.find(val => val.id == quotation_terms[0].id) || {}).content;
                    }

                    $scope.form.quotation_template_id = quotation_template_id;
                    toastr.success('Chọn thành công');
                    $scope.$applyAsync();
                    $scope.form.tabs.forEach(tab => $scope.updateStock(tab));
                }
            })
        }
    })
};

$scope.chooseTabQuotationTemplate = function(tab) {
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
                        $scope.updateStock(tab);
                        toastr.success('Chọn thành công');
                        $scope.$applyAsync();
                    }
                }
            });
        }
    })
};

@include('partials.modals.js.searchContactJs')

@include('partials.modals.js.searchProductQuotationJs')

@include('partials.modals.js.DeliveryPlace')

@include('partials.modals.js.searchCustomerJs')

@include('partials.modals.js.createHamletJs')

@include('products.productClassifyJs')

@include('partials.modals.js.locationJs')

tmpProductCallback = (response) => {
	if ($scope.current_tab) $scope.current_tab.addTmpProduct(response.data);
}

$scope.chooseTemplateQuotationModal = new BaseSearchModal({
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

$scope.chooseFirmQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('firmQuotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số báo giá"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"}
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
            $scope.chooseFirmQuotationModal.close();
        }
    })
};

$scope.chooseQuotation = function(quotationData) {
    sendRequest({
        type: "GET",
        url: `/admin/sale/firm-quotations/${quotationData.id}/getDataForCopy`,
        success: function(response) {
            let quotation = response.data;
            quotation.parent = quotation;
            delete quotation.approve_comment;
            if(quotation.is_template) quotation.project_quotation_template_id = quotation.id;
            quotation.is_template = 0;
            $scope.form = new FirmQuotation(quotation, {scope: $scope});

            $("#customer-demands").val(quotation.customer_demands).trigger('change');
            if($scope.form.customer) {
                $scope.getListComboCategory($scope.form.customer.id)
            }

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

$scope.changeDeliveryCost = function () {
    if(parseNumberString($scope.form.delivery_cost) > 0) {
        $scope.form.footer = $scope.form.footer.replace('chưa bao gồm', 'đã bao gồm');
    } else if(! (parseNumberString($scope.form.delivery_cost))) {
        $scope.form.footer = $scope.form.footer.replace('đ&atilde; bao gồm', 'chưa bao gồm');
    }
    $scope.$applyAsync();
}

@include('partials.modals.js.calculateDeliveryCost')
