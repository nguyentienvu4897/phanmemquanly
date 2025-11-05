@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chi tiết chuyến xe {{ $object->name }}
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
    <div class="text-right">
     @if ($object->canAccounting())
        <a href="{{ route('delivery-trip-accounting.create', ['delivery_trip_id' => $object->id]) }}" class="btn btn-success btn-cons">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
           <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>Hạch toán chuyến xe
        </a>
      @endif
      @if ($object->canAccounting())
{{--            <button type="button" class="btn btn-danger btn-cons" ng-click="submitDenyApprove(6)" ng-disabled="loading.submit">--}}
{{--                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>--}}
{{--                <i ng-if="!loading.submit" class="fa fa-times"></i>--}}
{{--                Không duyệt--}}
{{--            </button>--}}

             <button type="button" class="btn btn-danger btn-cons" data-toggle="modal" data-target="#rejectApproveModal" ng-readonly="loading.submit">
                 <i ng-if="!loading.submit" class="fa fa-times"></i>
                 <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                 Không duyệt
             </button>
        @endif
        <a href="{{ route('deliveryTrip.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

        <div class="modal fade" id="rejectApproveModal" tabindex="-1" role="dialog" aria-labelledby="rejectApproveLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="rejectApproveLabel" class="semi-bold">Không duyệt chuyến xe</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Nhập lý do không duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <textarea class="form-control" rows="3" ng-model="comment"></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors_deny_approved %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-danger"  ng-click="submitDenyApprove(6)">
                            <i ng-if="!loading.submit" class="fa fa-times"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Không duyệt
                        </button>
                    </div>
                </div>
            </div>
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
    $scope.isShow = 1;
    $scope.form = new DeliveryTrip(@json($data), 'show');
    $scope.form.activities = [
        ...(data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
        ...(data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
    ];

    // bảng giá hiệu lực
    $scope.priceList = @json($priceList);
    $scope.priceListDeliveryVehiclePayload = @json($priceListDeliveryVehiclePayload);

    $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

    $scope.getRoadCost = function(roadId) {
        $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

        // if($scope.form.is_two_way) {
        //     $scope.form.total_km_actual = $scope.form.road.km * 2;
        // } else {
        //     $scope.form.total_km_actual = $scope.form.road.km;
        // }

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
                    // $scope.form.total_cost_transition = Number($scope.form.delivery_recipe) + Number($scope.form._price_additional);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    @if ($status != 3)
        $scope.getRoadCost($scope.form.road_id);
    @endif

    $scope.submit = function() {
        $scope.loading.submit = true;
        $scope.$applyAsync();

        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryTrip.accounting', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.form.submit_data,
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

    $scope.submitDenyApprove = function(status) {
        let data = {
            status: status,
            comment: $scope.comment
        };

        if(! data.comment) {
            $scope.errors_deny_approved = 'Bắt buộc nhập';
            return;
        }

        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryTrip.denyApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryTrip.all') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

})
</script>
@endsection
