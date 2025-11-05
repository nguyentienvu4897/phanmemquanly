{{--<script>--}}
$scope.products = [];
$scope.loading = {};
$scope.price_types = price_types;
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.tabs = {
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate,
    'thanh_toan': getPrinciplePaymentValidate,
    'thong_tin_dat_hang': getPatientValidate,
}

$scope.listComboCategory = [];
$scope.getFileName = getFileName;
$scope.addition_attachments = [];
$scope.searchComboCategory = {
    name: null,
    product_name: null,
    product_code: null,
    product_model: null,
    firm_contract_id: null
}

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.job_application_file', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.amount');
    return [...percent, ...amount];
}
function getPrinciplePaymentValidate() {
    return ['credit_limit', 'payment_method', 'payment_slow_limit'];
}
function getPatientValidate() {
    return ['patient_name', 'patient_birthday', 'patient_gender', 'patient_mobile', 'patient_order_date', 'patient_delivery_date'];
}
function getTemplateValidate() {
    return ['contract_type', 'template_print_product', 'template_print_other', 'template'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.chooseFirmContractModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('zt.firmContract.searchData') !!}",
        data: function (d, context) {
            d.status = 3;
            d.contract_type = 7;
            d.type = 'zt_orders';
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số HĐNT"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số HĐNT"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
    ]
}, function(obj) {
    $scope.addFirmContractParent(obj);
});

$scope.addFirmContractParent = function(firmContract) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/zt-firm-contracts/${firmContract.id}/getDataForPrincipleOrder`,
        success: function(response) {
            if (response.success) {
                const parent_contract = response.data;
                $scope.form.parent_contract = parent_contract;
                $scope.form.parent_contract_id = parent_contract.id;
                $scope.form.tabs = parent_contract.tabs;
                $scope.form.groups = parent_contract.groups;
                $scope.form.revenue_costs = parent_contract.revenue_costs;
                $scope.form.revenue_cost_vat_percent = parent_contract.revenue_costs[0]?.vat_percent
                $scope.form.delivery_cost = parent_contract.delivery_cost;
                $scope.form.delivery_vat_percent = parent_contract.delivery_vat_percent;
                $scope.form.province_id = parent_contract.customer.province_id;
                $scope.form.district_id = parent_contract.customer.district_id;
                $scope.searchComboCategory.firm_contract_id = parent_contract.id;
                $scope.form.parent_contract.identity_card_date = parent_contract.identity_card_date ? parent_contract.identity_card_date : parent_contract.customer.grant_date;
                $scope.form.parent_contract.identity_card_place = parent_contract.identity_card_place ? parent_contract.identity_card_place : parent_contract.customer.grant_location;
                $scope.form.info_final_products = [];
                $scope.form.department_main = parent_contract.department_main;
                $scope.form.departments_support = parent_contract.departments_support;
                $scope.getListComboCategory(parent_contract.customer.id);


                $scope.$applyAsync();
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
    });
};

$scope.updateStock = function(tab) {
    if (!tab.products || !tab.products.length) return;

        let data = {
            employee_id: {{Auth::user()->id}},
            company_id: {{auth()->user()->info->company_id}},
            customer_id: tab.parent.customer ? tab.parent.customer.id : null,
            products: tab.products.map(val => ({
                product_id: val.product_id,
            }))
        };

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

$scope.updateProduct = function(product) {
    let products = $scope.form.info_final_products;
    // Kiểm tra nếu mảng data trống
    if (products.length == 0) {
        if (product.quantity > 0) {
            products.push(product);
        }
    } else {
        let found = false;
        let mess = false;
        // Kiểm tra trùng product_id
        products.forEach(item => {
            if (item.product_id === product.product_id) {
                if (product.quantity == 0) {
                    let archListI = $scope.form.archListI.filter(item => item.product_id == product.product_id);
                    if (archListI.length) {
                        mess = true;
                        archListI.forEach(i => {
                            i.product_id = '';
                            i.jaw = null;
                        });
                    }

                    let archListII = $scope.form.archListII.filter(item => item.product_id == product.product_id);
                    if (archListII.length) {
                        mess = true;
                        archListII.forEach(i => {
                            i.product_id = '';
                            i.jaw = null;
                        });
                    }
                }
                item.quantity = product.quantity;
                found = true;
            }
        });
        // Nếu không tìm thấy product_id
        if (!found && product.quantity > 0) {
            products.push(product);
        }
        // Lọc ra các product có quantity > 0
        products = products.filter(item => item.quantity > 0);

        if (mess) {
            toastr.warning('Dữ liệu vị trí răng cần làm đã bị xóa');
        }
    }
    $scope.form.info_final_products = products;
}


$scope.provinces = @json($provinces);
$scope.parseNumberString = parseNumberString;
$scope.accounts = @json($accounts);

$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])

$scope.submitDataToServer = function (status, url, action = 'POST', redirect = "{{ route('zt.firmContract.index', ['contract_type' => 8]) }}") {
    $scope.errors = {};
    let contract = $scope.form.submit_data;
    contract.job_application_file = null;
    $scope.loading.submit = true;
    contract.append('status', status)
    //contract.selectedIds = $scope.selectedIds;
    contract.append('selectedIds', $scope.selectedIds)
    $scope.addition_attachments.forEach((val, index) => {
        contract.append('job_application_file[]', $('#document' + index).get(0).files[0]);
    });
    {{-- contract._token = CSRF_TOKEN; --}}
    $.ajax({
        url: url,
        type: action,
        processData: false,
        contentType: false,
        headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
        data: contract,
        success: function(response) {
            if (response.success) {
                if (response.data.redirect) {
                    window.location.href = response.data.redirect;
                } else {
                    window.location.href = redirect;
                }
                toastr.success(response.message);
                $scope.loading.submited = true;
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
                $scope.loading.submit = false;

            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
            $scope.loading.submit = false;
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
}
$(document).on('click', '.nav-quotation-detail .nav-link', function () {
    let href = $(this).attr('href');
    if ($(`${href} .nav-item`).length) {
        $(`${href} .nav-link:first`).addClass('active')
        $(`${href} .tab-pane:first`).addClass('active')
    }
})
$scope.modalDiscountPercent = {};
$scope.open = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
    let value_discount =  Math.round($scope.modalDiscountPercent.value_after_extra * $scope.modalDiscountPercent._discount_percent / 100);
    $scope.modalDiscountPercent.value_discount = value_discount;
    $("#showModalDiscountPercent").modal('hide');
};

$scope.searchProductForTab = function(tab) {
    $scope.current_tab = tab;
    $scope.searchProduct(tab);
}

$scope.getListComboCategory = function(customer_id) {
    if(!customer_id) customer_id = $scope.form.parent_contract?.customer?.id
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
            firm_contract_id: $scope.searchComboCategory.firm_contract_id,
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
            customer_id: $scope.form.parent_contract?.customer?.id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addComboCategory(response.data);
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

$scope.deleteFile = function(file) {
    swal({
        title: "Xác nhận!",
        text: `Bạn chắc chắn muốn xóa file này?`,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            if ($scope.form.id) {
                sendRequest({
                    type: 'POST',
                    url: `/admin/sale/zt-principle-orders/${$scope.form.id}/deleteFile`,
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.job_application_file = response.data.job_application_file;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            } else {
                $scope.form.attachments = '';
                $scope.form.job_application_file = '';
            }
        }
    })
}

$scope.openInformationOrder = function(d, data) {
    $scope.error_modal = {};
    $scope.loading.detail = false;
    $scope.detail = {'id': data.id, 'name' : data.name, 'number': data.number, 'supply': data.supply, 'product_id': data.product_id ?? '', 'products': $scope.form.info_final_products, 'jaw' : data.jaw, 'data' : data};
    setTimeout(function() {
        $('.patient-product-id').val(data.product_id).trigger('change');
    }, 0);
    $('#modal-detail').modal('show');
}

@include('partials.modals.js.calculateDeliveryCost')
