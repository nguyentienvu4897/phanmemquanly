$scope.loading = {};
$scope.buyContract2Templates = buyContract2Templates;

{{-- $scope.currencies = currencies; --}}
$scope.hideCreateCustomer = true;
$scope.getFileName = getFileName;
$scope.shipping_methods = SHIPPING_METHODS;
$scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.current = {page: 1};
$scope.total_items = 0;
$scope.per_page = 10;

$scope.form_guarantee = {
    product_code: '',
    firm_warranty_code: ''
};

$scope.form_discrepancy = {
    product_code: '',
    discrepancy_code: ''
};

$scope.form_promotion = {
    pi_number: '',
    product_code: ''
}

$scope.tabs = {
    'template': ['template'],
    'chi_phi': ['promotions', 'product_guarantees', 'costs'],
    'hang_hoa': ['products'],
    'giao_hang': ['shippings', 'payments'],
    'giao_hang_nhanh': ['fast_deliveries']
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key_error in $scope.errors) {
        for (let key_check in $scope.tabs[tab]) {
            if (key_error.startsWith($scope.tabs[tab][key_check])) return true;
        }
    }
    return false;
}

var searchEmployeeType = 'Duyệt hợp đồng mua hàng nhập khẩu';
var searchEmployeeLevel = 1;
@include('partials.modals.js.searchEmployeeJs')

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
});

$(document).on('change', '.cost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.costs[index]._file_name = filename;
    $scope.$apply();
})


let draw = 0;

function paramsToObject(entries) {
    const result = {}
    for(const [key, value] of entries) {
        result[key] = value;
    }
return result;
}

if ($scope.form.mode == 'create') {
    $scope.form.search = location.search.substring(1);
}

const urlParams = new URLSearchParams($scope.form.search);
const entries = urlParams.entries();
const params = paramsToObject(entries);


$scope.getDetails = function() {
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('purchaseInvoice.getForContract') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            ...params,
            supplier_id: $scope.form.supplier_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.items = response.data;
                {{-- response.data.forEach(function(item) {
                    $scope.form.attachments += item.attachments;
                }) --}}
                if ($scope.form.mode == 'edit') {
                    $scope.form.syncContractQty();
                }
                $scope.form.currency = response.data[0]?.currency;
                $scope.form.currency_id = response.data[0]?.currency_id;
                $('.currency').trigger('change');
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.search = false;
            $scope.$applyAsync();
        }
    });
}

$scope.getSupplier = function() {
    $scope.form.supplier = {};
    $scope.form.deputy_id = '';
    $scope.form.deputy_name = '';
    $scope.form.deputy_role = '';
    $scope.form.products = [];
    if (!$scope.form.supplier_id) return;
    sendRequest({
        type: 'GET',
        url: "/admin/suppliers/" + $scope.form.supplier_id + "/getData",
        success: function(response) {
            if (response.success) {
                $scope.form.supplier = response.data;
                $scope.getFirmWarrantyConfirms(1, true);
                $scope.getDiscrepancyData(1, true);
            }
        },
    }, $scope);
}



$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    if ($scope.form.type_add_product == 'promotion') {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addPromotion(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    } else if ($scope.form.type_add_product == 'product_guarantee') {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProductGuarantee(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    } else {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/validateLanguage`,
            success: function(response) {
                if (response.success) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/products/${product.id}/getData?lang=en`,
                        success: function(response) {
                            if (response.success) {
                                $scope.form.addProduct(response.data);
                                toastr.success('Thêm thành công');
                            }
                        },
                    }, $scope);
                } else {
                    toastr.warning('Chưa đủ thông tin ngôn ngữ');
                }
            },
        }, $scope);
    }
};

@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.setCustomer = function(customer) {
    $scope.current_customer.customer_name = customer.fullname;
    $scope.current_customer.customer_id = customer.id;
}

$(document).on('change', '#attachments-chooser', function(e) {
    Array.from(this.files).forEach(file => {
        let item = $scope.addFile();
		let index = $scope.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})

$(document).on('change', '.fast_delivery_attachments', function (e) {
    let index = $(this).data('index');
    let parentIndex = $(this).data('parent_index');
    let filename = e.target.files[0].name;
    $scope.form.fast_deliveries[parentIndex].customers[index]._file_name = filename;
    $scope.$apply();
})

$scope.showListProducts = function(delivery) {
    $scope.delivery_list_products = delivery.products;
    $('#delivery_list_products').modal('show');
    $scope.$applyAsync();
}


$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

{{-- hàng bảo hành --}}
$scope.openSearchGuaranteeModal = function () {
    $('#search_guarantee_modal').modal('show');
    $scope.getFirmWarrantyConfirms(1, false);
    $scope.$applyAsync();
}

$scope.getFirmWarrantyConfirms = function (page = 1, type_all = false) {
    $scope.loading = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('firmWarrantyConfirm.getDataForContract') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            per_page: $scope.per_page,
            current_page: page,
            supplier_id: $scope.form.supplier_id,
            product_code: $scope.form_guarantee.product_code,
            firm_warranty_code: $scope.form_guarantee.firm_warranty_code,
            ignore_contract_id: $scope.ignore_contract_id,
            type_get_all: type_all,
        },
        success: function(response) {
            if (response.success) {
                $scope.firm_warranty_confirms = response.data.data;
                $scope.total = response.total;
                $scope.total_items = response.data.total;
                $scope.current.page = response.data.current_page;
                if (type_all) {
                    response.data.forEach(function(product) {
                        if (product.available_qty > 0) {
                            $scope.addProductGuarantee(product)
                        }
                    })
                }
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

$scope.pageChanged = function() {
    $scope.getFirmWarrantyConfirms($scope.current.page, false);
};

{{-- khuyến mại --}}
$scope.openSearchPromotionModal = function () {
    $('#search_promotion_modal').modal('show');
    $scope.getPromotionData(1);
    $scope.$applyAsync();
}

$scope.getPromotionData = function (page = 1) {
    $scope.loading = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('purchaseInvoice.getPromotionForContract') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            per_page: $scope.per_page,
            current_page: page,
            supplier_id: $scope.form.supplier_id,
            product_code: $scope.form_promotion.product_code,
            pi_number: $scope.form_promotion.pi_number,
            pids: $scope.form.pids,
            only_promotion: $scope.form.only_promotion,
            ignore_contract_id: $scope.ignore_contract_id
        },
        success: function(response) {
            if (response.success) {
                $scope.promotions = response.data.data;
                $scope.total = response.total;
                $scope.total_items = response.data.total;
                $scope.current.page = response.data.current_page;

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

$scope.pageChangedPromotion = function() {
    $scope.getPromotionData($scope.current.page);
};

{{-- thừa thiếu --}}
$scope.openSearchDiscrepancyModal = function () {
    $('#search_discrepancy_modal').modal('show');
    $scope.getDiscrepancyData(1, false);
    $scope.$applyAsync();
}

$scope.getDiscrepancyData = function (page = 1, type_all = false) {
    $scope.loading = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('inventory.discrepancy.getDataForContract') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            per_page: $scope.per_page,
            current_page: page,
            supplier_id: $scope.form.supplier_id,
            product: $scope.form_discrepancy.product,
            discrepancy_code: $scope.form_discrepancy.discrepancy_code,
            ignore_contract_id: $scope.ignore_contract_id,
            type_get_all: type_all,
        },
        success: function(response) {
            if (response.success) {
                $scope.firm_discrepancy_confirms = response.data.data;
                $scope.total = response.total;
                $scope.total_items = response.data.total;
                $scope.current.page = response.data.current_page;
                if (type_all) {
                    response.data.forEach(function(product) {
                        if (product.available_qty > 0) {
                            $scope.addProductDiscrepancy(product)
                        }
                    })
                }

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

$scope.pageChangedDiscrepancy = function() {
    $scope.getDiscrepancyData($scope.current.page);
};

$scope.clear = function (type = '') {
    if (type == 'promotion') {
        $scope.form_promotion = {
            pi_number: '',
            product_code: ''
        }
        $scope.getPromotionData(1);
    } else {
        $scope.form_guarantee = {
            product_code: '',
            firm_warranty_code: ''
        };
        $scope.getFirmWarrantyConfirms(1, false);
    }
}

$scope.addPromotion = function (product) {
    let status = false;
    $scope.form.promotions.forEach(function (promotion) {
        if (promotion.pi_promotion_id == product.pi_promotion_id) {
            status = true;
        }
    });
    if (status) {
        toastr.warning('Hàng hóa đã tồn tại');
        return false;
    }

    if (!$scope.form.currency_id) {
        $scope.form.currency_id = product.currency_id;
        $scope.form.currency = product.currency;
        $('.currency').trigger('change');
    }

    $scope.form.addPromotion(product);
    toastr.success('Thêm thành công');
}

$scope.addProductGuarantee = function (product) {
    let status = false;
    $scope.form.product_guarantees.forEach(function (g) {
        if (g.firm_warranty_confirm_item_id == product.firm_warranty_confirm_item_id) {
            status = true;
        }
    });
    if (status) {
        toastr.warning('Hàng hóa đã tồn tại');
        return false;
    }

    $scope.form.addProductGuarantee(product);
    toastr.success('Thêm hàng bảo hành thành công');
}

$scope.addProductDiscrepancy = function (product) {
    let status = false;
    $scope.form.product_discrepancies.forEach(function (g) {
        if (g.idhipp_id == product.idhipp_id) {
            status = true;
        }
    });
    if (status) {
        toastr.warning('Hàng hóa đã tồn tại');
        return false;
    }

    $scope.form.addProductDiscrepancy(product);
    toastr.success('Thêm hàng thừa thiếu thành công');
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};


@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])
