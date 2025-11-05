$scope.loading = {};
$scope.employees = EMPLOYEES;
$scope.companies = @json(\App\Model\Common\Company::getAll());
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
$scope.getFileName = getFileName;

$scope.getParentInfo = function () {
    if ($scope.form.self_inventory_id) {
        if (!$scope.form.self_inventory_id) return;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/self_inventories/" + $scope.form.self_inventory_id + "/getWarehouseIdsInventory",
            success: function(response) {
                if (response.success) {
                    $scope.warehouses = $scope.warehouses.filter(val => arrayInclude(response.data, val.id));
                    if (!$scope.form.warehouse_id) {
                        $scope.form.warehouse_id = response.data[0];
                        $scope.getSelfInventory();
                    }

                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);

    }
}



$scope.getSelfInventory = function () {
    sendRequest({
        type: 'GET',
        url: "/admin/warehouse/self_inventories/" + $scope.form.self_inventory_id + "/getForWarehouseInventoryExport",
        data: {
            warehouse_id: $scope.form.warehouse_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.self_inventory_code = response.self_inventory_code;
                $scope.form.details = response.data;
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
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
