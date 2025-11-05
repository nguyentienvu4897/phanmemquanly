{{--<script>--}}
    $scope.getInfoLaixe = function (road_id) {
        if($scope.tp_delivery) {
            let vehicle = $scope.tp_delivery.vehicles.find(val => val.vehicle_category_id == $scope.formDeliveryTrip.vehicle.vehicle_category_id);

            if(vehicle) {
                let payload = vehicle.payloads.find(val => val.vehicle_payload_id == $scope.formDeliveryTrip.vehicle.vehicle_payload_id);
                if(payload) {
                    let dm_cong_lai_xe = payload.driver_salary;
                    let km_dinh_muc = $scope.formDeliveryTrip.road?.km;
                    if($scope.formDeliveryTrip.is_two_way) {
                        km_dinh_muc *= 2;
                    }

                    let dm_xang = payload.fuel;
                    let dongia_nhienlieu = $scope.formDeliveryTrip.vehicle.fuel.price;
                    let dm_mai_lo = payload.bribery_cost;

                    let km_duyet = $scope.form.km_approved;
                    return {
                        'cong_lai_xe': dm_cong_lai_xe * km_duyet,
                        'xang': dongia_nhienlieu * dm_xang * km_duyet,
                        'mai_lo': dm_mai_lo * km_duyet,
                        've_cau_duong': $scope.formDeliveryTrip._toll_cost,
                        'km_dinh_muc': km_dinh_muc,
                        'km_thuc_chay': $scope.formDeliveryTrip.km_finish - $scope.formDeliveryTrip.km_start,
                        'chenh_lech': ($scope.formDeliveryTrip.km_finish - $scope.formDeliveryTrip.km_start) - km_duyet,
                        've_cau_duong_ct': $scope.formDeliveryTrip.toll_cost,
                    }

                    // let road = payload.roads.find(val => val.road_id == road_id);
                    // if(road) {
                    //
                    //
                    //
                    // }

                }

            }
        }
        return null;
    }
