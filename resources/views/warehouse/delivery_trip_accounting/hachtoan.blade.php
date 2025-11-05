@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Hạch toán Phiếu hạch toán chuyến xe chở hàng {{$deliveryTripAccounting->code}}
@endsection

@section('content')
    <div ng-controller="DeliveryTripAccounting">
        @include('warehouse.delivery_trip_accounting.form')

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" >
                Lưu h
            </button>
        </div>
    </div>


@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.warehouse.DeliveryTripActivity')
    @include('partials.classes.warehouse.DeliveryTrip')
    @include('warehouse.delivery_trip_accounting.DeliveryTripAccounting')
    @include('warehouse.delivery_trip_accounting.DeliveryTripAccountingActivity')
    <script>
        let role_by_company_current = true;
        app.controller('DeliveryTripAccounting', function ($scope, $http, $sce, $rootScope) {
            $scope.mode = 'show';
            $scope.type = 1;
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

            $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
            $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());

            $scope.chooseDeliveryTrip = function(id) {
                $.ajax({
                    type: 'GET',
                    url: '/admin/warehouse/delivery_trips/'+id+'/getData',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    },
                    success: function(response) {
                        $scope.priceList = response.priceList;
                        $scope.priceListDeliveryVehiclePayload = response.priceListDeliveryVehiclePayload;
                        $scope.type = response.type;
                        $scope.formDeliveryTrip = new DeliveryTrip(response.data);

                        $scope.formDeliveryTrip.activities = [
                            ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.warehouse_export_request.product_export_request.sum_amount_allocated_after_vat})),
                            ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.warehouse_import_request.product_import_request.sum_amount_after_extra_after_vat})),
                        ];
                        let deliveryTripAccounting = @json($deliveryTripAccounting);

                        let km_approved = response.data.km_approved;
                        if (parseInt(km_approved ?? 0) <= 0) {
                            if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.total_km_rated)) {
                                km_approved = response.data.total_km_suggest;
                            } else {
                                km_approved = 0;
                            }
                        }
                        $scope.form = new DeliveryTripAccounting({...deliveryTripAccounting, is_sent: response.data.is_sent, sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved});

                        $scope.form.activities = [
                            ...($scope.form.warehouse_exports || []).map(val =>
                                ({...val,
                                    warehouse_export_id: val.id,
                                    cost_contract: val.warehouse_export_request.product_export_request.sum_amount_allocated_after_vat,
                                })),

                            ...($scope.form.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.warehouse_import_request.product_import_request.sum_amount_after_extra_after_vat})),
                        ];

                        console.log($scope.form)
                        $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                        if ($scope.type !== 3) {
                            $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                        }
                        $scope.getNameDriver($scope.formDeliveryTrip.driver_id);
                        console.log($scope.formDeliveryTrip.road_id);
                        $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);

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

            $scope.chooseDeliveryTrip({{$deliveryTripAccounting->delivery_trip_id}});

            @include('warehouse.delivery_trip_accounting.formJs')

            $scope.loading = {};
            $scope.submit = function() {
                $scope.loading.submit = true;
                $scope.$applyAsync();
                let data = $scope.form.submit_data;
                data.congLaiXe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);
                data.delivery_recipe = $scope.formDeliveryTrip.delivery_recipe;

                $.ajax({
                    type: 'POST',
                    url: '/admin/warehouse/delivery_trip_accounting/'+{{$deliveryTripAccounting->id}}+'/submitHachtoan',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            {{--window.location.href = "{{ route('delivery-trip-accounting.index') }}";--}}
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
