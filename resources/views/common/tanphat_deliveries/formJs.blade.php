{{--<script>--}}
    $scope.chooseRoad = function (r) {
        $scope.road_avail = r;
        $("#roadModal").modal('show');
    }

    $scope.submitRoad = function () {

        if( $scope.form.roads.find(val => val.road_id == $scope.road_id)) {
            toastr.warning('Tuyến đường chọn đã tồn tại');
            return;
        }

        for( var i = 0, len = $scope.form.roads.length; i < len; i++ ) {
            var road = $scope.form.roads[i];
            if(road == $scope.road_avail) {
                $scope.form.roads[i].road_id = $scope.road_id;

                $scope.form.payloads.forEach(p => {
                    p.roads.forEach(r => {
                        if(! r.road_id) {
                            r.road_id = $scope.road_id;
                        }
                    })
                })

            }
        }

        $("#roadModal").modal('hide');
    }
