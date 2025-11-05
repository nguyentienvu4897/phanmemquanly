$scope.loading = {};
$scope.buyContract2Templates = buyContract2Templates;

$scope.currencies = currencies;
$scope.hideCreateCustomer = true;
$scope.getFileName = getFileName;
$scope.shipping_methods = SHIPPING_METHODS;

$scope.tabs = {
    'template': ['template'],
    'chi_phi': ['promotions', 'product_guarantees', 'costs'],
    'hang_hoa': ['products'],
    'giao_hang': ['shippings'],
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

var searchEmployeeType = 'Duyệt hợp đồng mua hàng trong nước';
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

$scope.updateHSCode = function(product) {
    if (!product.update_hs_code) return product.updating_hs_code = false;
    swal({
        title: "Bạn chắc chắn muốn lưu HS Code này?",
        text: "Bạn có chắc chắn muốn thực hiện?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true,
        closeOnCancel: true
    }, function (isConfirm) {
        if (isConfirm) {
            sendRequest({
                type: 'POST',
                url: "/admin/products/" + product.product_id + "/updateHSCode",
                data: {
                    hs_code: product.update_hs_code
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        product.product = response.data;
                        product.updating_hs_code = false;
                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, $scope);
        } else {
            product.updating_hs_code = false;
            $scope.$applyAsync();
        }
    })
}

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
{{-- let abc = '{"' + decodeURI($scope.form.search).replace(/"/g, '\\"').replace(/&/g, '","').replace(/=/g,'":"') + '"}';
console.log(abc);
let params = JSON.parse(abc); --}}
{{-- console.log(params); --}}

$scope.getDetails = function() {
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('inlandPurchaseInvoice.getForContract') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            ...params,
            supplier_id: $scope.form.supplier_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.items = response.data;
                if ($scope.form.mode == 'edit') {
                    $scope.form.syncContractQty();
                }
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
                $scope.form.supplier_type = $scope.form.supplier.type;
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
    $scope.errors['attachments.' + index] = null;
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

$scope.showContracts = function(object, type) {
    $('#showContracts').modal('show');
    $scope.loading.contract = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('buyContract2.getContracts') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            type: type,
            summary_detail_id: type == 'detail' ? object.id : null,
            summary_product_id: type == 'product' ? object.id : null
        },
        success: function(response) {
            if (response.success) {
                $scope.contracts = response.data;
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.contract = false;
            $scope.$applyAsync();
        }
    });
}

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
    console.log('111');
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

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])
