{{--<script>--}}
$scope.transition_types = TRANSITION_TYPES;
$scope.arrayInclude = arrayInclude;
$scope.getFileName = getFileName;
$scope.arrangeDeliveries = @json($arrangeDeliveries);
$scope.supplies = @json($supplies);

$scope.currentSelect = {};
$scope.showSelectPosition = function(obj, product_id, unit_id, warehouse_id, type = null, company_id) {
    $scope.currentSelect = { product_id, unit_id }
    $.ajax({
        type: 'GET',
        url: "{{ route('warehouseInfo.checkAndAutoFillPositionLot') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: { product_id, unit_id, warehouse_id, company_id, type: searchPositionType, firm_contract_id: $scope.form.warehouse_export_request.firm_contract_id},
        success: function(response) {
            if (response.success) {
                let position = response.data.position;
                let import_lot = response.data.lot;
                if (import_lot && !obj.lot.checkExistLot(position.id, import_lot.id, obj) && import_lot.unit_qty) {
                    obj.position = position;
                    obj.import_lot = import_lot;
                    $scope.$applyAsync();
                } else {
                    $scope.selectPosition(obj, product_id, unit_id, warehouse_id, type, company_id)
                }
            } else {
                $scope.selectPosition(obj, product_id, unit_id, warehouse_id, type, company_id)
            }
        },
    });
}

$scope.choosePosition = function(obj, position) {
    obj.position = position;
    obj.import_lot = null
    $scope.checkAndAutoFillLot(obj, position)
    $("#searchPosition").modal('hide');
}

$scope.checkAndAutoFillLot = function (obj, position) {
    $scope.currentSelect.position_id = position.id;
    $scope.currentSelect.company_id = $scope.form.warehouse_export_request.company_id;

    $.ajax({
        type: 'GET',
        url: "{{ route('warehouseInfo.getLotsInPosition') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.currentSelect,
        success: function(response) {
            if (response.success) {
                let lots = response.data;
                let import_lot = lots.length === 1 ? lots[0] : null;
                if (import_lot && !obj.lot.checkExistLot(obj.position.id, import_lot.id, obj) && import_lot.unit_qty) {
                    obj.import_lot = import_lot;
                    $scope.$applyAsync();
                }
            }
        },
    });
}

$scope.chooseImportLot = function(obj, import_lot) {
    if (obj.lot.checkExistLot(obj.position.id, import_lot.id, obj)) {
        toastr.warning('Thông tin đã tồn tại');
        return;
    }
    if (!import_lot.unit_qty) {
        toastr.warning('Không có hàng hóa');
        return;
    }
    obj.import_lot = import_lot;
    $("#searchImportLot").modal('hide');
}

$scope.updateStock = function(form) {
    if (!form.data_to_get_stock || !form.data_to_get_stock.length) return;
    form.products.forEach(lot => {
        lot.details.forEach(d => {
            if (!d.import_lot) d.import_lot = {};
            d.import_lot.unit_qty = 0;
        })
    })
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

$scope.submit = function(status = 3) {
    let data = $scope.form.submit_data;
    data.status = status;
    console.log(data);
    data = jsonToFormData(data);
    $scope.addition_attachments.forEach((val, index) => {
        data.append('attachments[]', $('#document' + index).get(0).files[0]);
    });
    if ($scope.form.reduce_qty) {
        swal({
            title: "Bạn đang xuất kho ít hơn số lượng đề nghị!",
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
                $scope.sendDataToServer(data);
            }
        })
    } else {
        $scope.sendDataToServer(data);
    }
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

$scope.calculateDelivery = function(form) {
    if (!form.road_id) form.total_km_actual = 0;
    else form.total_km_actual = form.roads.find(val => val.id == form.road_id).km;
}

$scope.tabs = {
    'chung': getCommonValidate,
    'van_chuyen': getDeliveryValidate,
    'boc_xep': getLoadingValidate,
}

function getCommonValidate() {
    return ['receiver_id', 'attachments'];
}

function getDeliveryValidate() {
    return ['driver_id', 'road_id', 'total_km_actual', 'transition_note', 'total_cost_transition', 'trips'];
}

function getLoadingValidate() {
    return ['total_packages', 'loading_cost', 'loading_note'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        console.log($scope.errors)
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.getRoads = function(form) {
    form.roads = [];
    form.road_id = '';
    if (!form.trip_id) return;
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/delivery_trips/" + form.trip_id + "/getRoads",
        data: {
            warehouse_id: form.warehouse_id
        },
        success: function(response) {
            if (response.success) {
                form.roads = response.data;
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.change = function(value, rent_type) {
    if(rent_type == 1) {
        $scope.form.arrange_delivery.price = $scope.arrangeDeliveries
            .find(val => val.id == value).company_price.toLocaleString('en') || 0;
    } else if(rent_type == 2) {
        $scope.form.arrange_delivery.price = $scope.arrangeDeliveries
            .find(val => val.id == value).price.toLocaleString('en') || 0;
    } else {
        $scope.form.arrange_delivery.price = 0;
        $scope.form.arrange_delivery.supplier_id = null;
        $scope.form.arrange_delivery.arrange_type = null;
        $scope.form.arrange_delivery.weight = 0;
        $scope.form.arrange_delivery.total_money = 0;
        $scope.form.arrange_delivery.vat = 0;
        $scope.form.arrange_delivery.cost_debt = null;
        $scope.form.arrange_delivery.work = null;
        $scope.form.arrange_delivery.account = null;
        $scope.form.executors = [];
    }
}
