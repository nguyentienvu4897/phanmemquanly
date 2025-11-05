$scope.roles = @json(\App\Model\Common\Role::getForSelect());
$scope.price_types = price_types;
$scope.types = QUOTATION_TYPES;
$scope.products = [];

$scope.errors = {};

$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.searchEmp = {
    role: "",
    keyword: ""
};

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.addProduct = function(product) {
    let rate_liquidation = $scope.form.is_liquidation && product.group && product.group.rate_liquidation ? product.group.rate_liquidation : null;
    let used = $scope.products.find(val => val.id == product.id);
    if (used) {
        $scope.form.addProduct(used);
        toastr.success('Thêm thành công');
        $scope.$applyAsync();
    } else {
        let data = {
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer ? $scope.form.customer.id : null,
            check_promo: 1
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
                    response.data.rate_liquidation = rate_liquidation;
                    $scope.form.addProduct(response.data);
                    $scope.products.push(response.data);
                    toastr.success('Thêm thành công');
                    $scope.updateStock($scope.form);
                }
            }
        });
    }
};

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('quotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.quotation_type =  quotationType === 'cost-fix' ? 3 : 1;
            d.type = 'index';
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
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
    ]
}, function(obj) {
    $scope.addQuotationParent(obj);
});

$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.origins = @json(\App\Model\Product\Origin::getForSelect());
$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());

$scope.addNewProduct = function() {
    $("#addNewProduct").modal("show");
};

$scope.removeProduct = function(index) {
    $scope.form.removeProduct(index);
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

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
});

$(document).on('click', '.add-delivery-place', function() {
    $scope.createDeliveryPlaceModal($scope.form.customer, $scope.form);
})

$(document).on('click', '.choose-place', function() {
    let index = $(this).data('index');
    $scope.form.chooseDeliveryPlace($scope.form.customer.delivery_places[index]);
    $scope.$applyAsync();
})

$(document).on('click', '.edit-place', function() {
    let index = $(this).data('index');
    $scope.editDeliveryPlaceModal($scope.form.customer, $scope.form.customer.delivery_places[index], $scope.form);
    $scope.$applyAsync();
})

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    $scope.updateStock($scope.form);
}

$scope.updateStock = function(form) {
    if (!form.quotation_products || !form.quotation_products.length) return;
    if (!form.stock_query) {
        form.quotation_products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
            val.join_qty = 0;
        })
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            customer_id: form.customer ? form.customer.id : null,
            products: form.quotation_products.map(val => ({
                product_id: val.product_id,
            }))
        };
        let query = form.stock_query.split("-");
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
            },
        });
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.joinStockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    form.updateJoinStock(response.data);
                    $scope.$applyAsync();
                } else {
                    toastr.warning(response.message);
                }
            },
        });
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

$scope.addAccessories = function(product) {
    if (!product.quotation_qty) return;
    $scope.form.addProduct(product, product.quotation_qty);
    toastr.success('Thêm thành công');
    $scope.updateStock($scope.form);
}

$scope.chooseQuotationTemplate = function(form) {
    if (!form.quotation_template_id) return;
    swal({
        title: "Nếu bạn chọn báo giá mẫu này, những sản phẩm hiện có trên màn hình sẽ bị thay thế bởi sản phẩm của báo giá mẫu.",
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
                url: `/admin/sale/quotation_templates/${form.quotation_template_id}/getDataForUse`,
                success: function(response) {
                    if (response.success) {
                        form.useQuotationTemplate(response.data);
                        toastr.success('Chọn thành công');
                        $scope.$applyAsync();
                    }
                }
            });
        }
    })
};

tmpProductCallback = (response) => {
	$scope.form.addTmpProduct(response.data);
}

$scope.checkVat = function(status = 1, tmp = false) {
	if ($scope.form._vat_percent) $scope.submitData(status, tmp);
	else {
		sendRequest({
			type: 'POST',
			url: "{{ route('product.checkNeedVat') }}",
			data: { products: $scope.form.quotation_products.map(val => val.product_id) },
			success: function(res) {
				if (res.success) {
					$scope.submitData(status, tmp);
				} else {
					swal({
						title: res.message,
						text: "Bạn có chắc chắn muốn thực hiện?",
						type: "warning",
						showCancelButton: true,
						confirmButtonClass: "btn-danger",
						confirmButtonText: "Xác nhận",
						cancelButtonText: "Hủy",
						closeOnConfirm: true
					}, function(isConfirm) {
						if (isConfirm) {
							$scope.submitData(status, tmp);
						}
					})
				};
			}
		})
	}
}

//z
//

$scope.tabs = {
    'chi_phi': getCommonValidate
}

function getCommonValidate() {
    return ['costs'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}
