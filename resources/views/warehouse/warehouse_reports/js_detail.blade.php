$scope.loading = {};
$scope.errors = {};
$scope.houses = @json(App\Model\Warehouse\House::getForSelect());
$scope.rows = @json(App\Model\Warehouse\Row::getForSelect());
$scope.spaces = @json(App\Model\Warehouse\Space::getForSelect());
$scope.positions = @json(App\Model\Warehouse\Position::getForSelect());

$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.employees = EMPLOYEES;
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.cates = cates;

$scope.findWarehouse = function(id) {
    return $scope.warehouses.find(val => val.id == id) || {};
}

$scope.warehouseHouses = function(warehouse) {
    return $scope.houses.filter(val => val.warehouse_id == warehouse);
}

$scope.findHouse = function(id) {
    return $scope.houses.find(val => val.id == id) || {};
}

$scope.toggleHouse = function(e) {
    if (!$scope.form.houses) $scope.form.houses = [];
    if (e.target.checked) $scope.form.houses.push(e.target.value);
    else $scope.form.houses = $scope.form.houses.filter(val => val != e.target.value);
}

$scope.findRow = function(id) {
    return $scope.rows.find(val => val.id == id) || {};
}

$scope.toggleRow = function(e) {
    if (!$scope.form.rows) $scope.form.rows = [];
    if (e.target.checked) $scope.form.rows.push(e.target.value);
    else $scope.form.rows = $scope.form.rows.filter(val => val != e.target.value);
}

$scope.houseRows = function(house) {
    return $scope.rows.filter(val => val.house_id == house);
}

$scope.findSpace = function(id) {
    return $scope.spaces.find(val => val.id == id) || {};
}

$scope.toggleSpace = function(e) {
    if (!$scope.form.spaces) $scope.form.spaces = [];
    if (e.target.checked) $scope.form.spaces.push(e.target.value);
    else $scope.form.spaces = $scope.form.spaces.filter(val => val != e.target.value);
}

$scope.rowSpaces = function(row) {
    return $scope.spaces.filter(val => val.row_id == row);
}

$scope.togglePosition = function(e) {
    if (!$scope.form.positions) $scope.form.positions = [];
    if (e.target.checked) $scope.form.positions.push(e.target.value);
    else $scope.form.positions = $scope.form.positions.filter(val => val != e.target.value);
}

$scope.spacePositions = function(space) {
    return $scope.positions.filter(val => val.space_id == space);
}

$scope.warehousePositions = function(warehouse) {
    return $scope.positions.filter(val => val.warehouse_id == warehouse && !val.space_id);
}

$scope.changeWareHouse = function() {
    if ($scope.form.warehouses) {
        $scope.acc_warehouses = acc_warehouses.filter(c => c.warehouse_id == $scope.form.warehouses);
        $scope.form.acc_warehouses = acc_warehouses.filter(w => w.warehouse_id == $scope.form.warehouses).map(w => w.id);
    }
}

$scope.arrayInclude = arrayInclude;

$scope.current = {page: 1};
$scope.total_items = 0;
$scope.per_page = 20;
let draw = 0;

$scope.getIndex = function(index) {
	return ($scope.current.page - 1) * $scope.per_page + index + 1;
}
