$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
$scope.houses = @json(\App\Model\Warehouse\House::select(['id', 'name', 'warehouse_id'])->get());
$scope.rows = @json(\App\Model\Warehouse\Row::select(['id', 'name', 'house_id'])->get());
$scope.spaces = @json(\App\Model\Warehouse\Space::select(['id', 'name', 'row_id'])->get());

$scope.availableHouses = function(obj) {
    if (!obj.warehouse_id) return [];
    return $scope.houses.filter(val => val.warehouse_id == obj.warehouse_id)
}

$scope.changeWarehouse = function(obj) {
    obj.house_id = '';
    obj.row_id = '';
    obj.space_id = '';
    $('.select2').trigger('change');
}

$scope.availableRows = function(obj) {
    if (!obj.warehouse_id || !obj.house_id) return [];
    return $scope.rows.filter(val => val.house_id == obj.house_id)
}

$scope.changeHouse = function(obj) {
    obj.row_id = '';
    obj.space_id = '';
    $('.select2').trigger('change');
}

$scope.availableSpaces = function(obj) {
    if (!obj.warehouse_id || !obj.house_id || !obj.row_id) return [];
    return $scope.spaces.filter(val => val.row_id == obj.row_id)
}

$scope.changeRow = function(obj) {
    obj.space_id = '';
    $('.select2').trigger('change');
}

function setLevel(obj, source) {
    obj.warehouse_id = source.warehouse_id;
    obj.house_id = source.house_id;
    obj.row_id = source.row_id;
    obj.space_id = source.space_id;
}
