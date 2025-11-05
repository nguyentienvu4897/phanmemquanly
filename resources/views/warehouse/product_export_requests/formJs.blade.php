{{--<script>--}}
$scope.getFileName = getFileName;
$scope.transition_types = TRANSITION_TYPES;
$scope.promo_warehouse_ids = @json(\App\Model\Warehouse\Warehouse::getPromoWarehouse());
$scope.companies = @json(\App\Model\Common\Company::getAll());

{{--$scope.updateCheckbox = function (form) {--}}
{{--    const products = form.tab_products.filter(p => p.need_export);--}}
{{--    form.products.forEach(val => {--}}
{{--        val._need_export = !!false;--}}
{{--        products.forEach(p => {--}}
{{--            if (val.product_id == p.product_id && val.unit_id == p.unit_id) {--}}
{{--                val._need_export = !!true;--}}
{{--            }--}}
{{--        })--}}
{{--    })--}}
{{--}--}}

$scope.updateStock = function(form) {

    if (!form.products || !form.products.length) return;
    if (form.type == 7 && (form.is_export_direct || form.kind_of_import == 1)) {
        const createdID = form.product_transfer_requests[0].created_by;
        form.product_transfer_requests.forEach(function (val) {
            if (createdID != val.created_by) {
                toastr.warning('Phiếu yêu cầu chuyển hàng không cùng 1 người yêu cầu. Vui lòng kiểm tra lại!');
                return false;
            }
        })
    }
    sendRequest({
        type: 'POST',
        url: "{{ route('warehouseInfo.stockOfProducts') }}",
        data: {
            firm_contract_id: form.firm_contract?.id ? form.firm_contract.id : '',
            warehouse_group_id: form.warehouse_group_id,
            warehouse_id: form.warehouse_id,
            customer_id: form.customer_id,
            is_export_direct: form.is_export_direct ? 1 : 0,
            company_id: form.type == 7 ? form.export_company_id : '',
            products: [...form.products, ...form.accessories].map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id
            })),
            employee_id: (form.type == 7 && form.is_export_direct) ? $scope.form.product_transfer_requests[0].created_by : ''
        },
        success: function(response) {
            if (response.success) {
                form.updateInStock(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);

    if (form.firm_contract?.tabs) {
        form.tabs.forEach(tab => {
            tab.products.forEach(val => {
                val.in_stock = 0;
                val.prepick_qty = 0;
            })
        })
    }

}
$scope.updateStockCombo = function(form) {
    sendRequest({
        type: 'POST',
        url: "{{ route('warehouseInfo.stockOfProducts') }}",
        data: {
            warehouse_id: form.promo_warehouse_id,
            customer_id: form.customer_id,
            products: [...form.all_combos].map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id
            }))
        },
        success: function(response) {
            if (response.success) {
                form.updateInStockCombo(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.addProduct = function(product) {
    if ($scope.form.is_borrow && $scope.form.products.find(val => val.product_id == product.id)) {
        toastr.warning('Hàng hóa đã tồn tại');
        return;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        data: {
            is_export_direct: $scope.form.is_export_direct ,
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer_id ,
            warehouse_id: $scope.form.warehouse_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'phu_kien': getAccessoryValidate,
}

function getAccessoryValidate() {
    let qty = $scope.form.accessories.map((e, i) => 'products.' + i + '.qty');
    let unit_id = $scope.form.accessories.map((e, i) => 'products.' + i + '.unit_id');
    return [...qty, ...unit_id];
}

function getProductValidate() {
    let qty = $scope.form.products.map((e, i) => 'products.' + i + '.qty');
    return [...qty];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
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

$scope.searchComboCampaign = new BaseSearchModal({
    title: "Chương trình khuyến mại",
    ajax: {
        url: "{!! route('comboCampaign.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'active';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'category', orderable: false, title: "Chương trình"},
        {data: 'name', title: "Tên"},
        {data: 'code', title: "Mã"},
        {data: 'from_date', orderable: false, title: "Ngày bắt đầu"},
        {data: 'to_date', orderable: false, title: "Ngày kết thúc"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã khuyến mại"},
        {data: 'name', search_type: "text", placeholder: "Tên khuyến mại"},
        {data: 'from_date', search_type: "date", placeholder: "Ngày bắt đầu"},
        {data: 'to_date', search_type: "date", placeholder: "Ngày kết thúc"},
        {data: 'model_name', search_type: "text", placeholder: "Model"},
        {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
        {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
    ]
}, function(obj) {
    $scope.selectComboCampaign(obj);
})

$scope.searchProductTransferRequest = new BaseSearchModal({
    title: "Phiếu yêu cầu chuyển hàng",
    ajax: {
        url: "{!! route('productTransferRequest.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'can_request';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_by', title: "Người tạo"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        {
            data: 'created_by', search_type: "select", placeholder: "Người tạo",
            column_data: EMPLOYEES
        },
    ]
}, function(obj) {
    $scope.chooseProductTransferRequest(obj.id);
})

$scope.chooseProductTransferRequest = function(id) {
    if ($scope.form.product_transfer_requests.find(val => val.id == id)) return toastr.warning('Phiếu đã được chọn');
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/product_transfer_requests/" + id + "/getDataForProductExportRequest",
        success: function(response) {
            if (response.success) {
                if ($scope.form.is_export_direct || $scope.form.kind_of_import == 1) {
                    console.log($scope.form.product_transfer_requests, response.data);
                    if ($scope.form.product_transfer_requests.length > 0) {
                        const createdID = $scope.form.product_transfer_requests[0].created_by;
                        if (createdID != response.data.created_by) {
                            toastr.warning('Phiếu yêu cầu chuyển hàng không cùng 1 người yêu cầu. Vui lòng kiểm tra lại!');
                            return false;
                        }
                    }
                }
                $scope.form.addProductTransferRequest(response.data);
                $scope.updateStock($scope.form);
            } else toastr.warning(response.message);
        }
    }, $scope);
}

$scope.getProductChecked = function () {
    return JSON.stringify($scope.form.products.map(val => val.product_id));
}

$scope.checkWithCreator = function(arr) {
    if (arr.length === 0) {
        return true;
    }

    const createdID = arr[0].created_by;

    for (let i = 1; i < arr.length; i++) {
        if (arr[i].created_by !== createdID) {
            return false;
        }
    }

    return true;
}

$scope.selectComboCampaign = function(campaign) {
    if (!$scope.form.promo_warehouse_id) {
        toastr.warning('Chưa chọn kho khuyến mại');
        return false;
    }
    sendRequest({
        type: 'GET',
        url: "/admin/sale/combo_campaigns/" + campaign.id + "/getDataForUse",
        data: {
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addComboCampaign(response.data);
                toastr.success('Áp dụng thành công');
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchCustomerJs')

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
	$scope.form.customer_id = customer.id;
	$scope.updateStock($scope.form);
}
