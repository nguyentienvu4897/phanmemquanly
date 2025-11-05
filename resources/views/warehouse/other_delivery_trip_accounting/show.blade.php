@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
     Phiếu hạch toán chuyến xe khác {{$deliveryTripAccounting->code}}
@endsection

@section('content')
    <div ng-controller="DeliveryTripAccounting">
        @include('warehouse.other_delivery_trip_accounting.form')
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
            $scope.mode = 'show';
            $scope.searchDeliveryTrip = new BaseSearchModal({
                title: "Chuyến xe",
                ajax: {
                    url: "{!! route('deliveryTrip.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.status = 1;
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
            $scope.employees = @json($employees);

            $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
            $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
            $scope.employees = @json($employees);
            $scope.type = 1;
            $scope.chooseDeliveryTrip = function(id) {
                $.ajax({
                    type: 'GET',
                    url: '/admin/other_delivery_trips/'+id+'/getData',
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
                        let deliveryTripAccounting = @json($deliveryTripAccounting);
                        $scope.form = new OtherDeliveryTripAccounting({...deliveryTripAccounting, is_sent: response.data.is_sent, sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved});
                        // $scope.form = new OtherDeliveryTripAccounting({other_delivery_trip_id: response.data.id, delivery_tax_included: response.data.delivery_tax_included});

                        // if(response.data.warehouse_exports.length || response.data.warehouse_imports.length) {
                        //     $scope.form.activities = [
                        //         ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export: val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //         ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import: val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        //     ];
                        // } else {
                        // }


                        console.log($scope.form.activities)
                        $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                        if ($scope.type !== 3 && $scope.formDeliveryTrip.road_not_default != 1) {
                            $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                        }
                        $scope.getNameDriver($scope.formDeliveryTrip.driver_id);
                        console.log($scope.formDeliveryTrip.road_id);
                        if ($scope.type != 3 && $scope.formDeliveryTrip.road_not_default != 1) {
                            $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                        }

                        console.log($scope.formDeliveryTrip);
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

            $scope.chooseDeliveryTrip({{$deliveryTripAccounting->other_delivery_trip_id}});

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
                            $scope.formDeliveryTrip.total_cost_transition = Number($scope.formDeliveryTrip.delivery_recipe) + Number($scope.formDeliveryTrip._price_additional);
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
                $scope.$applyAsync();
                let data = $scope.form.submit_data;
                data.congLaiXe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                data.delivery_recipe = $scope.formDeliveryTrip.delivery_recipe;
                data.status = status;

                $.ajax({
                    type: 'PUT',
                    url: '/admin/warehouse/delivery_trip_accounting/'+{{$deliveryTripAccounting->id}},
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery-trip-accounting.index') }}?type=all";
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

        });



    </script>
@endsection
