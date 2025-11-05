if (!$scope.provinces) $scope.provinces = {};
if (!$scope.districts) $scope.districts = {};
if (!$scope.wards) $scope.wards = {};
if (!$scope.hamlets) $scope.hamlets = {};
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

$scope.getDistricts = function(province, object, selector = null) {
    object.district_id = "";
    object.ward_id = "";
    object.hamlet_id = "";
    if (province && !$scope.districts[province]) {
        var url = "/admin/location/provinces/" + province + "/districts";
        $scope.data_loading.district = true;
        $.get(url, function(response) {
            if (response.success) {
                $scope.districts[province] = response.data;
                $scope.data_loading.district = false;
                $scope.$apply();
                reinitSelect2(selector);
            }
        });
    }
}

$scope.getWards = function(district, object, selector = null) {
    object.ward_id = "";
    object.hamlet_id = "";
    if (district && !$scope.wards[district]) {
        var url = "/admin/location/districts/" + district + "/wards";
        $scope.data_loading.ward = true;
        $.get(url, function(response) {
            if (response.success) {
                $scope.wards[district] = response.data;
                $scope.data_loading.ward = false;
                $scope.$apply();
                reinitSelect2(selector);
            }
        });
    }
}

$scope.getHamlets = function(ward, object, selector = null) {
    object.hamlet_id = "";
    if (ward && !$scope.hamlets[ward]) {
        var url = "/admin/location/wards/" + ward + "/hamlets";
        $scope.data_loading.hamlet = true;
        $.get(url, function(response) {
            if (response.success) {
                $scope.hamlets[ward] = response.data;
                $scope.data_loading.hamlet = false;
                $scope.$apply();
                reinitSelect2(selector);
            }
        });
    }
}
