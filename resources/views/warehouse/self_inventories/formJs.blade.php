$scope.arrayInclude = arrayInclude;
$scope.loading = {};
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
$scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany());
if ($scope.form.warehouses.length > 0) {
    $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
}

$scope.changeWarehouse = () => {
    $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
    $scope.form._company_rentals = $scope.company_rentals.map(val => val.id);
}

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'thanh_vien': getMemberValidate,
}

function getProductValidate() {
    return ['products'];
}

function getMemberValidate() {
    let employee_id = $scope.form.members.map((e, i) => 'members.' + i + '.employee_id');
    let role_id = $scope.form.members.map((e, i) => 'members.' + i + '.role_id');
    return [...employee_id, ...role_id, 'members'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.getOptions = function() {
    return {
        warehouses: $scope.form.warehouses,
        type: 'has_stock',
        is_self_inventory: 1
    }
}

$scope.setOtherProdCurrent = function (index) {
    $scope.current_product = $scope.form.other_products[index];
    console.log($scope.current_product)
}

$scope.addProduct = function(product) {
    if ($scope.form.type_add == 'other_product') {
        let status = false;
        $scope.form.other_products.forEach (function (other_product) {
            if (other_product.product_id == product.id) {
                status = true;
            }
        })
        if (status) {
            return toastr.warning('Hàng hóa đã được chọn');
        }
    } else {
        if ($scope.form.checkProductExist(product)) {
            return toastr.warning('Hàng hóa đã được chọn');
        }
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getDataForInventory`,
        data: {
            warehouses: $scope.form.warehouses,
            company_rentals: $scope.form.company_rentals
        },
        success: function(response) {
            if (response.success) {
                if ($scope.form.type_add == 'other_product') {
                    $scope.current_product.product_name = response.data.product_name;
                    $scope.current_product.product_id = response.data.product_id;
                    $scope.current_product.product_code = response.data.code;
                    $scope.current_product.unit_name = response.data.unit_name;
                    $scope.current_product.unit_id = response.data.unit_id;
                    $scope.current_product.product = response.data.product;
                    $scope.current_product.model_name = response.data.model_name;
                    $scope.current_product.qty = response.data.qty;
                    $scope.current_product.positions = response.data.positions;
                    $scope.current_product.type = 'product';
                } else {
                    $scope.form.addProduct(response.data);
                }
                toastr.success('Thêm thành công');
            } else {
                $("#pick_"+ product.id).prop('checked', false);
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.removeProduct = function (product) {
    let index = $scope.form.products.findIndex(val => val.product_id == product.id);
    if (index != -1) {
        $scope.form.removeProduct(index);
        $scope.$applyAsync();
    }

}

$scope.getProductChecked = function () {
    return JSON.stringify($scope.form.products.map(val => val.product_id));
}

$scope.updateStock = function(form) {
    if (!form.data_to_get_stock || !form.data_to_get_stock.length) return;
    sendRequest({
        type: 'POST',
        url: "{{ route('warehouseInfo.lotStockOfProducts') }}",
        data: {
            details: form.data_to_get_stock
        },
        success: function(response) {
            if (response.success) {
                form.updateInStock(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

getParentInfo();

function getParentInfo() {
    if ($scope.self_inventory_request_id) {
        if (!$scope.self_inventory_request_id) return;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/self_inventory_requests/" + $scope.self_inventory_request_id + "/getDataForSelfInventory",
            success: function(response) {
                if (response.success) {
                    $scope.form = new SelfInventory(response.data, {mode: 'create', scope: $scope});
                    $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
                    $scope.form._company_rentals = $scope.company_rentals.map(val => val.id);
                    $('.select-warehouse').val($scope.form.warehouses).select2();
                    toastr.success('Lấy dữ liệu thành công');
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    } else if ($scope.self_inventory_request_all_id) {
        if (!$scope.self_inventory_request_all_id) return;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/self_inventory_request_alls/" + $scope.self_inventory_request_all_id + "/getDataForSelfInventory",
            success: function(response) {
                if (response.success) {
                    $scope.form = new SelfInventory(response.data, {mode: 'create', scope: $scope});
                    $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
                    $scope.form._company_rentals = $scope.company_rentals.map(val => val.id);
                    $('.select-warehouse').val($scope.form.warehouses).select2();
                    toastr.success('Lấy dữ liệu thành công');
                } else {
                    toastr.warning(response.message);

                }
            }
        }, $scope);
    }
}

$scope.getDataForSelfInventory = (obj) => {
    if (obj.type == "self_inventory_request") {$scope.self_inventory_request_id = obj.id;}
    if (obj.type == "self_inventory_request_all") {$scope.self_inventory_request_all_id = obj.id;}

    getParentInfo();
}

$scope.searchSelfInventory = new BaseSearchModal({
    title: "Kế hoạch kiểm kê hàng hóa",
    ajax: {
        url: "{!! route('self_inventory.getDataForSelfInventoryRequest') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'wait-approve';
        }
    },
    language: i18nDataTable,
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
    $scope.getDataForSelfInventory(obj);
    $scope.$applyAsync();
});

$scope.clearParent = () => {
    $scope.form.self_inventory_request_id = null;
    $scope.form.self_inventory_request_all_id = null;
    $scope.form = new SelfInventory({}, {mode: 'create', scope: $scope});
    $('.select-warehouse').val($scope.form.warehouses).select2();
    $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
    $scope.form._company_rentals = $scope.company_rentals.map(val => val.id);
    $scope.$applyAsync();
}
