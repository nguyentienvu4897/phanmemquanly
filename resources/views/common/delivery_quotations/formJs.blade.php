{{--<script>--}}
    $scope.loading = {};
    $scope.arrayInclude = arrayInclude;
    $scope.priceListValid = @json($priceListValid);
    $scope.provinces = @json(\App\Model\Common\Province::getForSelect());
    $scope.start_points = @json(\App\Model\Common\DeliveryStartPoint::getForSelect());
    $scope.changePriceListValid = function (id) {
        if (id) {
            let url = '{{ route('price-list-valid-delivery.getData', ['id' => 'pId']) }}';
            url = url.replace('pId', id);

            $.ajax({
                type: 'GET',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function (response) {
                    $scope.form.date_valid_to = moment(response.data.date_valid_to, "YYYY-MM-DD").format("DD/MM/YYYY");
                    $scope.form.date_valid_from = moment(response.data.date_valid_from, "YYYY-MM-DD").format("DD/MM/YYYY");
                    $scope.form.km_actual = response.data.km_actual
                },
                error: function (e) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            });
        }
    }


    // chọn tất tuyến đường
    $scope.allRoads = function () {
        let road_available_ids = $scope.form.roads.map(r => r.road_id);
        let roads = $scope.form.all_roads.filter(val => !arrayInclude(road_available_ids, val.id));

        roads.forEach(r => {
                $scope.form.payloads.forEach(p => {
                    let road = {
                        cost: 0,
                        approve_cost: 0,
                        road_id: r.id,
                        km: r.km
                    }
                    p.addRoadDefine(road);
                })
            }
        );
    }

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

    $scope.road = {};
    $scope.addQuickRoad = function () {
        if(!$scope.road.start_point_id || !$scope.road.province_id) {
            toastr.warning('Vui lòng chọn điểm xuất phát và tỉnh');
            return;
        }

        $.ajax({
            type: 'GET',
            url: "{{ route('road.getRoadByProvince') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                start_point_id: $scope.road.start_point_id,
                province_id: $scope.road.province_id
            },
            success: function(response) {
                if(response.data.length) {
                    let road_available_ids = $scope.form.roads.map(r => r.road_id);
                    if(road_available_ids.length > 800) {
                        toastr.warning('Số lượng tuyến đường không vượt quá 800');
                        return;
                    }
                    let roads = response.data.filter(val => !arrayInclude(road_available_ids, val.id));
                    roads.forEach(r => {
                            $scope.form.payloads.forEach(p => {
                                let road = {
                                    cost: 0,
                                    approve_cost: 0,
                                    road_id: r.id,
                                    km: r.km
                                }
                                p.addRoadDefine(road);
                            })
                        }
                    );
                    toastr.success('Áp dụng thành công');
                } else {
                    toastr.warning('Không tìm thấy tuyến đường phù hợp');
                }



            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.search = false;
                $scope.$applyAsync();
            }
        });
    }
