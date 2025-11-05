@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Duyệt chuyến xe {{ $object->name }}
@endsection

@section('content')
<div ng-controller="Warehouse">
        @if ($status == 1)
            @include('warehouse.delivery_trips.approve.company')
        @elseif ($status == 2)
            @include('warehouse.delivery_trips.approve.other')
        @else
            @include('warehouse.delivery_trips.approve.shipping')
        @endif
    <hr>
    <div class="text-right">
{{--        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit || !form.is_valid">--}}
{{--            <i ng-if="!loading.submit" class="fa fa-save"></i>--}}
{{--            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--            Duyệt--}}
{{--        </button>--}}

        <button type="button" class="btn btn-success btn-cons" ng-click="submit(4)" ng-disabled="loading.submit" ng-if="is_start">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt xe xuất phát
        </button>

        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit" ng-if="is_finish">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Kết thúc chuyến xe
        </button>
        @if ($object->canApproveAgain())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
        @endif


        <a href="{{ route('deliveryTrip.all') }}" class="btn btn-danger btn-cons">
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
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.DeliveryTripActivity')
@include('partials.classes.warehouse.DeliveryTrip')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    let data = @json($data);
    data.ischeck = {{ $status }};
    $scope.form = new DeliveryTrip(data);
    $scope.form.activities = [
        // ...(data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.warehouse_export_request.product_export_request.sum_amount_allocated_after_vat})),
        ...(data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
        ...(data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
        // ...(data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.warehouse_import_request.product_import_request.sum_amount_after_extra_after_vat})),
    ];

   // bảng giá hiệu lực
    $scope.priceList = @json($priceList);
    $scope.priceListDeliveryVehiclePayload = @json($priceListDeliveryVehiclePayload);

    $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

    $scope.is_start = false;
    $scope.is_finish = false;

    if (getParam('type')) {
        if(getParam('type') == 'start') {
            $scope.is_start = true;
        }

        if(getParam('type') == 'finish') {
            $scope.is_finish = true;
        }
    }

    // thay đổi tuyến đường
    $scope.changeRoad = function () {
        // lấy cước 1 chiều từ bảng giá đang có hiệu lực
         $scope.getRoadCost($scope.form.road_id)
    }

    $scope.getRoadCost = function(roadId) {
        $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);
        $scope.form.total_km_actual = $scope.form.road.km;
        $scope.form.total_km_rated = $scope.form.road.km;

        sendRequest({
            type: 'GET',
            url: "{{ route('price-list-valid-delivery.getCost') }}",
            data: {
                road_id: roadId,
                vehicle_category_id: $scope.form.vehicle_category_id,
                vehicle_payload_id: $scope.form.vehicle_payload_id,
            },
            success: function(response) {
                if (response.success) {
                    $scope.form.road.cost = response.data.cost;
                    $scope.form.total_cost_transition = Number($scope.form.delivery_recipe) + Number($scope.form._price_additional);

                    if (getParam('type')) {
                        if(getParam('type') == 'start') {
                            setTimeout(() => {
                                $scope.form.changeTotalCostTransition();
                            });
                        }
                    }


                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);

        $scope.form.is_two_way = false;
    }

    if(data.ischeck != 3 && $scope.is_start) {
        $scope.getRoadCost($scope.form.road_id);
    } else if(data.ischeck != 3 && $scope.is_finish) {

        if($scope.form.road) {
            sendRequest({
                type: 'GET',
                url: "{{ route('price-list-valid-delivery.getCost') }}",
                data: {
                    road_id: $scope.form.road_id,
                    vehicle_category_id: $scope.form.vehicle_category_id,
                    vehicle_payload_id: $scope.form.vehicle_payload_id,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.form.road.cost = response.data.cost;

                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }

    }

{{--    @if ($status != 3)--}}
{{--        $scope.getRoadCost($scope.form.road_id);--}}
{{--    @endif--}}

    $scope.addition_attachments = [];

    // status = 4(action duyệt xe xuất phát) update về status đang chạy
    // status = 1(action kết thúc chuyến) update về status chờ hạch toán
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        $scope.$applyAsync();
        let data = $scope.form.submit_data;
        data.action = getParam('type');
        data.status = status;

        if( data.action == 'finish' && data.ischeck == 1) {
            let array_attachments = $scope.addition_attachments.concat($scope.form.documents)
            if( ($scope.form.total_km_rated && $scope.form.total_km_suggest) && ($scope.form.total_km_real < $scope.form.total_km_suggest)) {
                toastr.warning("Km đề xuất duyệt không được vượt quá km thực chạy");
                $scope.loading.submit = false;
                $scope.$applyAsync();

                return;
            }

            if( ($scope.form.total_km_rated && $scope.form.total_km_suggest) && ($scope.form.total_km_rated != $scope.form.total_km_suggest) && (!$scope.form.diff_note || !array_attachments.length)) {
                toastr.warning("Km đề xuất duyệt khác Km định mức. Vui lòng nhập ghi chú và file đính kèm");
                $scope.loading.submit = false;
                $scope.$applyAsync();

                return;
            }
        }


        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });

        let sum_transition_cost = $scope.form.activities.reduce((acc, cur) => {
            return acc + cur._total_cost_transition;
        }, 0);


        console.log($scope.form._total_cost_transition)
        console.log($scope.form.total_cost_transition)
        console.log(Number($scope.form.delivery_recipe))

        if(! $scope.form.delivery_recipe || Number($scope.form.delivery_recipe) == 0) {
            toastr.warning('Chưa có bảng giá hiệu lực vận chuyển');
            $scope.loading.submit = false;
            $scope.$applyAsync();

            return;
        }

        @if ($status == 3)
            if(Math.round(sum_transition_cost) != $scope.form._total_cost_shipping) {
                toastr.warning('Tổng cước vận chuyển khác với cước đã chia');
                $scope.loading.submit = false;
                $scope.$applyAsync();

                return;
            }
        @else
            if(Math.round(sum_transition_cost) != $scope.form._total_cost_transition) {
                    toastr.warning('Tổng cước vận chuyển khác với cước đã chia');
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
            }
        @endif


        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryTrip.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryTrip.all') }}";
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

    $scope.calculateDelivery = function(form) {
        if (!form.road_id || !form.vehicle_id) form.road = null;
        else {
            sendRequest({
                type: 'GET',
                url: "{{ route('deliveryTrip.getRoadInfo', $object->id) }}",
                data: {
                    road_id: form.road_id,
                    vehicle_id: form.vehicle_id,
                },
                success: function(response) {
                    if (response.success) {
                        form.road = response.data;
                        form.total_km_actual = form.road.km;
                        form.calculateTransitionCost();
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }



    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })

})
</script>
@endsection
