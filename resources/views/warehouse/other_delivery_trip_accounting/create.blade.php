@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập phiếu hạch toán chuyến xe khác
@endsection

@section('content')
    <div ng-controller="DeliveryTripAccounting">
        @include('warehouse.other_delivery_trip_accounting.form')

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>

            <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và duyệt
            </button>

            <a href="{{ route('other-delivery-trip-accounting.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.common.OtherDeliveryTrip')
    @include('partials.classes.common.OtherDeliveryTripActivity')
    @include('warehouse.other_delivery_trip_accounting.OtherDeliveryTripAccounting')
    @include('warehouse.other_delivery_trip_accounting.OtherDeliveryTripAccountingActivity')
    <script>
        let role_by_company_current = true;
        app.controller('DeliveryTripAccounting', function ($scope, $http, $sce, $rootScope) {
            $scope.searchDeliveryTrip = new BaseSearchModal({
                title: "Chuyến xe",
                ajax: {
                    url: "{!! route('otherDeliveryTrip.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.status = 1;
                        d.forAccounting = 1;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'name', title: "Tên"},
                    {
                        data: 'license_plate', orderable: false, title: "BSX",
                        render: function(data) {
                            return data.name;
                        }
                    },
                    {data: 'status', orderable: false, title: "Trạng thái"},
                    {data: 'created_by', title: "Người tạo"}
                ],
                search_columns: [
                    {data: 'name', search_type: "text", placeholder: "Tên"},
                ],
                in_modal: true
            }, function(obj) {
                $scope.chooseDeliveryTrip(obj);
            })

            $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
            $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
            $scope.employees = @json($employees);
            $scope.type = 1;

            $scope.chooseDeliveryTrip = function(parent) {
                $.ajax({
                    type: 'GET',
                    url: '/admin/other_delivery_trips/'+parent.id+'/getData',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    },
                    success: function(response) {
                        $scope.priceList = response.priceList;
                        $scope.priceListDeliveryVehiclePayload = response.priceListDeliveryVehiclePayload;
                        $scope.type = response.type;
                        $scope.formDeliveryTrip = new OtherDeliveryTrip(response.data);


                        if(response.data.warehouse_exports.length || response.data.warehouse_imports.length) {
                            $scope.formDeliveryTrip.activities = [
                                ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                                ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            ];
                        } else {
                            $scope.formDeliveryTrip.activities = [
                                ...(response.data.activities || [])
                            ];
                        }
                        let km_approved = response.data.km_approved;
                        if (parseInt(km_approved ?? 0) <= 0) {
                            if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.total_km_rated)) {
                                km_approved = response.data.total_km_suggest;
                            } else {
                                km_approved = 0;
                            }
                        }

                        $scope.form = new OtherDeliveryTripAccounting({other_delivery_trip_id: response.data.id, delivery_tax_included: response.data.delivery_tax_included, is_sent: response.data.is_sent, sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved});

                        if(response.data.warehouse_exports.length || response.data.warehouse_imports.length) {
                            $scope.form.activities = [
                                ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                                ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                           ];
                        } else {
                            $scope.form.activities = [
                               ...(response.data.activities || [])
                            ];
                        }

                        $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                        if ($scope.type !== 3 && $scope.formDeliveryTrip.road_not_default != 1) {
                            $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                            $scope.getNameDriver($scope.formDeliveryTrip.company_driver_id);
                            let congLaixe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                            console.log( $scope.form.activities);
                            $scope.ve_cau_duong_cong_thuc = congLaixe ? congLaixe.ve_cau_duong_ct : 0;
                        }

                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
                $scope.searchDeliveryTrip.close();
                $scope.$applyAsync();
            };


            // thay đổi tuyến đường
            $scope.changeRoad = function () {
                // lấy cước 1 chiều từ bảng giá đang có hiệu lực
                $scope.getRoadCost($scope.formDeliveryTrip.road_id)
            }

            $scope.getRoadCost = function(roadId) {
                $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);

                if($scope.formDeliveryTrip.is_two_way) {
                    $scope.formDeliveryTrip.total_km_actual = $scope.formDeliveryTrip.road.km * 2;
                } else {
                    $scope.formDeliveryTrip.total_km_actual = $scope.formDeliveryTrip.road.km;
                }

                sendRequest({
                    type: 'GET',
                    url: "{{ route('price-list-valid-delivery.getCost') }}",
                    data: {
                        road_id: roadId,
                        vehicle_category_id: $scope.formDeliveryTrip.vehicle_category_id,
                        vehicle_payload_id: $scope.formDeliveryTrip.vehicle_payload_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.formDeliveryTrip.road.cost = response.data.cost;
                            // $scope.formDeliveryTrip.total_cost_transition = Number($scope.formDeliveryTrip.delivery_recipe) + Number($scope.formDeliveryTrip._price_additional);
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }

            $scope.getNameDriver = function (driver_id) {
                return $scope.formDeliveryTrip.drivers.find(val => val.id == driver_id)?.name;
            }

            $scope.tp_delivery = @json($tp_delivery);

            @include('warehouse.other_delivery_trip_accounting.formJs')

            $scope.loading = {};
            $scope.submit = function(status) {
                $scope.loading.submit = true;

                let data = $scope.form.submit_data;
                if ($scope.type !== 3) {
                    data.congLaiXe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                    if(! data.congLaiXe && $scope.formDeliveryTrip.company_driver_id) {
                        // gửi hàng nên không check được tuyến đường
                        if (!$scope.formDeliveryTrip.is_sent) {
                            toastr.warning("Không tìm thấy xe, trọng tải tuyến đường phù hợp trong công thức vận chuyển");
                            $scope.loading.submit = false;
                            $scope.$applyAsync();

                            return;
                        }
                    }
                }

                data.delivery_recipe = $scope.formDeliveryTrip.delivery_recipe;
                data.status = status;

                if($scope.form.sum_transition_cost != $scope.formDeliveryTrip.cost_need_allocation) {
                    toastr.warning("Tổng cước đã chia không bằng tổng cước vận chuyển thực tế");
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
                }

                if( $scope.formDeliveryTrip.is_form_3 && (parseInt($scope.formDeliveryTrip.total_km_suggest) > parseInt($scope.formDeliveryTrip.km)) && !$scope.form.km_approved ) {
                    toastr.warning("Vui lòng nhập Km duyệt");
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
                }


                if(status == 2) {
                    if($scope.formDeliveryTrip._toll_cost > $scope.ve_cau_duong_cong_thuc) {
                        swal({
                            title: "Xác nhận!",
                            text: `Vé cầu đường đang lớn hơn định mức. Bạn có đồng ý duyệt?`,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function(isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    type: 'POST',
                                    url: "{{ route('other-delivery-trip-accounting.store') }}",
                                    headers: {
                                        'X-CSRF-TOKEN': CSRF_TOKEN
                                    },
                                    data: data,
                                    success: function(response) {
                                        if (response.success) {
                                            toastr.success(response.message);
                                            window.location.href = "{{ route('other-delivery-trip-accounting.index') }}?type=all";
                                        } else {
                                            $scope.errors = response.errors;
                                            toastr.warning(response.message);
                                        }
                                    },
                                    error: function() {
                                        toastr.error('Đã có lỗi xảy ra');
                                    },
                                    complete: function() {
                                        $scope.loading.submit = false;
                                        $scope.$applyAsync();
                                    }
                                });
                            } else {
                                $scope.loading.submit = false;
                                $scope.$applyAsync();
                            }
                        })
                    } else {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('other-delivery-trip-accounting.store') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: data,
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('other-delivery-trip-accounting.index') }}?type=all";
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            },
                            error: function() {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading.submit = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                } else {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('other-delivery-trip-accounting.store') }}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        data: data,
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.href = "{{ route('other-delivery-trip-accounting.index') }}?type=all";
                            } else {
                                $scope.errors = response.errors;
                                toastr.warning(response.message);
                            }
                        },
                        error: function() {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function() {
                            $scope.loading.submit = false;
                            $scope.$applyAsync();
                        }
                    });
                }


            }

            if (getParam('other_delivery_trip_id')) {
                let other_delivery_trip_id = getParam('other_delivery_trip_id');
                $.ajax({
                    type: 'GET',
                    url: '/admin/other_delivery_trips/'+other_delivery_trip_id+'/getData',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    },
                    success: function(response) {
                        $scope.priceList = response.priceList;
                        $scope.priceListDeliveryVehiclePayload = response.priceListDeliveryVehiclePayload;
                        $scope.type = response.type;
                        $scope.formDeliveryTrip = new OtherDeliveryTrip(response.data);
                        // if(response.data.warehouse_exports.length || response.data.warehouse_imports.length) {
                        //     $scope.formDeliveryTrip.activities = [
                        //         ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export: val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //         ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import: val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //     ];
                        // } else {
                            $scope.formDeliveryTrip.activities = [
                                ...(response.data.activities || [])
                            ];
                        // }


                        let km_approved = response.data.total_km_suggest;


                        let required_km_approved = true;


                        // if($scope.formDeliveryTrip.is_form_3) {
                        //     if (parseInt(km_approved ?? 0) <= 0) {
                        //         if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.km)) {
                        //             km_approved = response.data.total_km_suggest;
                        //         } else {
                        //             km_approved = 0;
                        //             required_km_approved = true;
                        //         }
                        //     }
                        // } else {
                        //     if (parseInt(km_approved ?? 0) <= 0) {
                        //         if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.total_km_rated)) {
                        //             km_approved = response.data.total_km_suggest;
                        //         } else {
                        //             km_approved = 0;
                        //         }
                        //     }
                        // }

                        $scope.form = new OtherDeliveryTripAccounting({other_delivery_trip_id: response.data.id,
                            delivery_tax_included: response.data.delivery_tax_included, is_sent: response.data.is_sent,
                            sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved, required_km_approved: required_km_approved});

                        // if(response.data.warehouse_exports.length || response.data.warehouse_imports.length) {
                        //     $scope.form.activities = [
                        //         ...(response.data.activities || []),
                        //         // ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export: val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //         // ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import: val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //     ];
                        // } else {
                            $scope.form.activities = [
                                ...(response.data.activities || [])
                            ];
                        // }

                        $scope.form.activities.forEach(val => {
                            if(val.is_bulky) {
                                val.work_id = 10;
                            }
                        })

                        $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                        if ($scope.type !== 3 && $scope.formDeliveryTrip.road_not_default != 1) {
                                $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                                $scope.getNameDriver($scope.formDeliveryTrip.company_driver_id);
                                let congLaixe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                                console.log($scope.form.activities);
                                $scope.ve_cau_duong_cong_thuc = congLaixe ? congLaixe.ve_cau_duong_ct : 0;
                        }



                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
                $scope.searchDeliveryTrip.close();
                $scope.$applyAsync();

            }


        });



    </script>
@endsection
