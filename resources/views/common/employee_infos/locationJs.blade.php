$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

if (!$scope.provinces_residence) $scope.provinces_residence = {};
if (!$scope.districts_residence) $scope.districts_residence = {};
if (!$scope.wards_residence) $scope.wards_residence = {};

if (!$scope.provinces_address) $scope.provinces_address = {};
if (!$scope.districts_address) $scope.districts_address = {};
if (!$scope.wards_address) $scope.wards_address = {};

$scope.data_loading = {};

$scope.getProvinces = function(nation, object, selector = null) {
    object.province_id = "";
    object.district_id = "";
    object.ward_id = "";
    object.hamlet_id = "";
    if (nation && !$scope.provinces[nation]) {
    var url = "/admin/location/nations/" + nation + "/provinces";
    $scope.data_loading.province = true;
    $.get(url, function(response) {
    if (response.success) {
        $scope.provinces[nation] = response.data;
        $scope.data_loading.province = false;
        $scope.$apply();
        reinitSelect2(selector);
    }
    });
    }
    }

$scope.getDistrictsResidence = function(province, object, selector = null) {
    object.district_id_residence = "";
    object.ward_id_residence  = "";
    if (province && !$scope.districts_residence[province]) {
    var url = "/admin/location/provinces/" + province + "/districts";
    $scope.data_loading.district_residence = true;
    $.get(url, function(response) {
    if (response.success) {
    $scope.districts_residence[province] = response.data;
    $scope.data_loading.district_residence = false;
    $scope.$apply();
    reinitSelect2(selector);
    }
    });
}
}


$scope.getDistrictsAddress = function(province, object, selector = null) {
object.district_id_address = "";
object.ward_id_address  = "";
if (province && !$scope.districts_address[province]) {
var url = "/admin/location/provinces/" + province + "/districts";
$scope.data_loading.district_address = true;
$.get(url, function(response) {
if (response.success) {
$scope.districts_address[province] = response.data;
$scope.data_loading.district_address = false;
$scope.$apply();
reinitSelect2(selector);
}
});
}
}

$scope.getWardsResidence = function(district, object, selector = null) {
object.ward_id_residence = "";
if (district && !$scope.wards_residence[district]) {
var url = "/admin/location/districts/" + district + "/wards";
$scope.data_loading.ward_residence = true;
$.get(url, function(response) {
if (response.success) {
$scope.wards_residence[district] = response.data;
$scope.data_loading.ward_residence = false;
$scope.$apply();
reinitSelect2(selector);
}
});
}
}


$scope.getWardsAddress = function(district, object, selector = null) {
object.ward_id_address = "";
if (district && !$scope.wards_address[district]) {
var url = "/admin/location/districts/" + district + "/wards";
$scope.data_loading.ward_address = true;
$.get(url, function(response) {
if (response.success) {
$scope.wards_address[district] = response.data;
$scope.data_loading.ward_address = false;
$scope.$apply();
reinitSelect2(selector);
}
});
}
}
