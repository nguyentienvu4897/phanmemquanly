{{--<script>--}}
$scope.transition_types = TRANSITION_TYPES;

$scope.choosePosition = function(obj, position) {
    if (obj.lot.checkExistPosition(position.id, obj)) {
        toastr.warning('Vị trí đã được chọn');
        return;
    }

    obj.position = position;

    if ($scope.form.same_location) {
        let products = [];
        $scope.form.products.forEach(p => {
            products.push({product_id: p.product_id, unit_id: p.unit_id});
        })
        $scope.positionArray;
        $scope.syncQtyPositionProducts(products, position);
    }

    $("#searchPosition").modal('hide');
}


$scope.syncQtyPositionProducts = function (products, position) {
    $.ajax({
        type: 'POST',
        url: "{{ route('warehouseInfo.getQtyPositionProducts') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        async:false,
        data: {
            products: products,
            position_id: position.id,
        },
        success: function(response) {
            $scope.positionArray = response.data
            $scope.form.products.forEach(p => {
                p.details.forEach(d => {
                    let _position = $scope.positionArray.find(val => val.product_id == p.product_id);
                    d.position = {..._position, unit_qty: _position?.unit_qty};
                })
            })
        },
        error: function(e) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$apply();
        }
    });

}

$scope.getFileName = getFileName;

$scope.calculateDelivery = function(form) {
    if (!form.road_id) form.total_km_actual = 0;
    else form.total_km_actual = form.roads.find(val => val.id == form.road_id).km;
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
