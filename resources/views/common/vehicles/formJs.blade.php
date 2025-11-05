$scope.categories = @json(\App\Model\Common\VehicleCategory::getForSelect());
$scope.payloads = @json(\App\Model\Common\VehiclePayload::getForSelect());
$scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::select(['id', 'name'])->where('status', 1)->get());
$scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::where('status', 1)->get());
$scope.vehicleModels = @json(\App\Model\Common\VehicleModel::where('status', 1)->get());
$scope.licensePlates = @json(\App\Model\Common\LicensePlate::where('status', 1)->get());
$scope.companies = @json(\App\Model\Common\Company::getAll());
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.fuels = @json(\App\Model\Common\Fuel::getForSelect());
$scope.driver_types = DRIVER_TYPES;

$scope.availableBrands = function(obj) {
    if (!obj.vehicle_manufact_id) return [];
    return $scope.vehicleBrands.filter(val => val.vehicle_manufact_id == obj.vehicle_manufact_id)
}

$scope.changeManufact = function(obj) {
    obj.vehicle_brand_id = '';
    obj.vehicle_model_id = '';
    $('.select2').trigger('change');
}

$scope.availableModels = function(obj) {
    if (!obj.vehicle_manufact_id || !obj.vehicle_brand_id) return [];
    return $scope.vehicleModels.filter(val => val.vehicle_brand_id == obj.vehicle_brand_id)
}

$scope.changeBrand = function(obj) {
    obj.vehicle_model_id = '';
    $('.select2').trigger('change');
}

function setLevel(obj, source) {
    obj.vehicle_manufact_id = source.vehicle_manufact_id;
    obj.vehicle_brand_id = source.vehicle_brand_id;
    obj.vehicle_model_id = source.vehicle_model_id;
}

$scope.availableDepartments = function(obj) {
    if (!obj.company_id) return [];
    return $scope.departments.filter(val => val.company_id == obj.company_id)
}

$scope.changeCompany = function(obj) {
    obj.department_id = '';
    setTimeout(() => {
        $('.select2-dynamic').trigger('change');
    })
}
