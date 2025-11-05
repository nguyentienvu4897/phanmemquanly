$scope.coefficient_price_delivery = {{auth()->user()->info->company->coefficient_price_delivery}};
$scope.shippingCost = {
    road_id: '',
    vehicle_brand_id: '',
    roads: [],
    vehicleCategories: [],
    results: [],
    selectedRoad: {}
}

$scope.showModalCalculateDeliveryCost = function () {
    let data = {
        province_id: $scope.form.province_id,
        district_id: $scope.form.district_id,
    }
    if (data.province_id) {
        $('#modalCalculateDeliveryCost').modal('show');
        $.ajax({
            type: 'GET',
            url: '{!! route('road.searchData') !!}',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data,
            success: function(response) {
                $scope.shippingCost.roads = response.data;
                $scope.shippingCost.vehicleCategories = [];
                $scope.shippingCost.road_id = '';
                $scope.shippingCost.vehicle_brand_id = '';
                $scope.$applyAsync();
            },
        });
    } else {
        toastr.warning('Vui lòng chọn địa chỉ giao hàng để sử dụng tính năng này.');
    }
}

var vehiclePayloads = null;

$scope.handleSelectRoad = function () {
    $.ajax({
        type: 'GET',
        url: '{!! route('deliveryContract.calculateDeliveryCost') !!}',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {road_id: $scope.shippingCost.road_id},
        success: function(response) {
            $scope.shippingCost.results = response.data;
            $scope.shippingCost.selectedRoad = {}
            if (response.data.length) {
{{--                $scope.shippingCost.selectedRoad = response.data[0];--}}
                const key = 'id';
                let vehicleCategories = response.data.map(item => { return {id: item.vehicle_category_id, name: item.c_name}})
                $scope.shippingCost.vehicleCategories = [...new Map(vehicleCategories.map(item => [item[key], item])).values()];

                vehiclePayloads = response.data.map(item => { return {id: item.vehicle_payload_id, name: item.p_name, vehicle_category_id: item.vehicle_category_id}});
{{--                $scope.shippingCost.vehiclePayloads = [...new Map(vehiclePayloads.map(item => [item[key], item])).values()];--}}
        }
                $scope.$applyAsync();
        },
        });
    }

$scope.handleSelectVehicle = function () {
    const key = 'id';
    let rsp = $scope.shippingCost.results.filter(r => r.road_id == $scope.shippingCost.road_id && r.vehicle_category_id == $scope.shippingCost.vehicle_category_id)
    {{--    $scope.shippingCost.selectedRoad = rsp[0]--}}
    if (vehiclePayloads) {
        $scope.shippingCost.vehiclePayloads = vehiclePayloads.filter(v => v.vehicle_category_id == $scope.shippingCost.vehicle_category_id);
        $scope.shippingCost.vehiclePayloads = [...new Map($scope.shippingCost.vehiclePayloads.map(item => [item[key], item])).values()];
        $scope.shippingCost.selectedRoad = {}
        $scope.shippingCost.vehicle_payload_id = null;
        $scope.$applyAsync();
    }
}

$scope.handleSelectPayload = function () {
    let rsp = $scope.shippingCost.results.filter(r => r.road_id == $scope.shippingCost.road_id && r.vehicle_category_id == $scope.shippingCost.vehicle_category_id && r.vehicle_payload_id == $scope.shippingCost.vehicle_payload_id)

    $.ajax({
        type: 'POST',
        url: "{!! route('deliveryContract.calculateShippingCost') !!}",
        headers: {
        'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            items: rsp
        },
        success: function(response) {
            if (response.success) {
                $scope.shippingCost.selectedRoad = response.data
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });

{{--    $scope.shippingCost.selectedRoad = rsp--}}
{{--    $scope.$applyAsync();--}}
}

$scope.useDeliveryCostTmp = function () {
    if ($scope.shippingCost.selectedRoad?.cost)
        $scope.form.delivery_cost = $scope.shippingCost.selectedRoad.cost * $scope.coefficient_price_delivery;
        $scope.delivery_cost_tmp = $scope.shippingCost.selectedRoad.cost * $scope.coefficient_price_delivery;
    $('#modalCalculateDeliveryCost').modal('hide');
}
