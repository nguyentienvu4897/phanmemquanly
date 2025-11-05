@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Duyệt chuyến xe khác
@endsection

@section('content')
    <div ng-controller="Common">
        @include('common.other_delivery_trips.form')

        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(4)" ng-disabled="loading.submit" ng-if="is_start">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt xe xuất phát
            </button>

            <button type="button" class="btn btn-success btn-cons" ng-click="submit(5)" ng-disabled="loading.submit" ng-if="is_finish">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Kết thúc chuyến xe
            </button>


            @if($object->canApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>

                <button type="button" class="btn btn-danger btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>

            @endif

            <a href="{{ route('otherDeliveryTrip.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>

        @include('partials.modals.searchEmployee')

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.common.OtherDeliveryTrip')
    @include('partials.classes.common.OtherDeliveryTripActivity')
    <script>
        var searchEmployeeType = 'Duyệt chuyến xe khác';
        var role_by_company_current = true;
        var searchEmployeeLevel = null;

        app.controller('Common', function($scope, $http, $location, $sce) {
            $scope.form = new OtherDeliveryTrip(@json($object));
            console.log($scope.form.km)
            $scope.employees = @json($employees);
            $scope.isEdit = true;
            @if($approve == 1)
                $scope.isShow = true;
            @endif

            @include('common.other_delivery_trips.formJs')

            $scope.chaneVehicleCategory($scope.form.vehicle_category_id)

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data.action = getParam('type');

                if(! $scope.form._total_cost_transition || $scope.form._total_cost_transition == 0) {
                    toastr.warning('Chưa có bảng giá hiệu lực vận chuyển');
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
                }

console.log($scope.form.sum_transition_cost)
console.log($scope.form._total_cost_transition)
                if($scope.form.sum_transition_cost != $scope.form._total_cost_transition) {
                    toastr.warning("Tổng cước đã chia không bằng tổng cước vận chuyển thực tế");
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
                }

                console.log($scope.form.vehicle.is_tanphat)
                if( data.action == 'finish' && $scope.form.vehicle.is_tanphat ) {

                    let array_attachments = $scope.addition_attachments.concat($scope.form.documents)

                    if( ($scope.form.total_km_rated && $scope.form.total_km_suggest) && ($scope.form.total_km_real < $scope.form.total_km_suggest)) {
                        toastr.warning("Km đề xuất duyệt không được vượt quá km thực chạy");
                        $scope.loading.submit = false;
                        $scope.$applyAsync();

                        return;
                    }

                    if( ($scope.form.total_km_rated && $scope.form.total_km_suggest) && ($scope.form.total_km_rated != $scope.form.total_km_suggest) && (!$scope.form.note || !array_attachments.length)) {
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

                $.ajax({
                    type: 'POST',
                    url: "{{ route('otherDeliveryTrip.submitApprove', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('otherDeliveryTrip.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.changeEmployeeApprove = function() {
                $scope.searchEmployeeModal();
            };
            $scope.$on('employeeApprove', function(event, data) {
                swal({
                    title: "Xác nhận!",
                    text: `Xác nhận gửi cho ${data.name} duyệt?`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    if (isConfirm === false) return false;
                    $scope.submit(2, data.id);
                })
            });

            @include('partials.modals.js.searchEmployeeJs');


            $scope.searchWarehouseExport = function (employee_id, e) {
                new BaseSearchModal({
                    title: "Phiếu nhập/ xuất kho",
                    ajax: {
                        url: "{!! route('searchWarehouseExportAndImport') !!}",
                        data: function (d, context) {
                            d.type = 'for_other_delivery_trip';
                            d.type2 = 2;
                            d.product_export_requester = employee_id;
                            d.product_import_requester = employee_id;
                            DATATABLE.mergeSearch(d, context);
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã phiếu"},
                        {data: 'created_by', title: "Người tạo"},
                        {data: 'created_at', title: "Ngày tạo"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người tạo",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'type2', search_type: "select", placeholder: "Loại phiếu",
                            column_data: [{id: 1, name: "Phiếu nhập kho"}, {id: 2, name: "Phiếu xuất kho"}]
                        },
                    ]
                }, function(obj) {
                    $scope.chooseRequest(obj, e);
                }).open()
            }

            const arrayColumn = (array, column) => {
                return array.map(item => item[column]);
            };

            $scope.chooseRequest = function(obj, e) {
                if(obj.warehouse_export_request_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/warehouse_exports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                e.warehouse_export = response.data;
                                e.warehouse_export_id = response.data.id;

                                let warehouse_exports = $scope.form.activities.map(function (a) {
                                    return a.warehouse_export;
                                });

                                const road_ids = arrayColumn(warehouse_exports, 'road_id').filter(item => item != null);
                                let unique = [...new Set(road_ids)];

                                console.log(road_ids);
                                console.log(unique);
                                if(road_ids.length != unique.length) {
                                } else {
                                    $scope.form.road_id = road_ids[0];
                                }

                                console.log($scope.form.road_id)

                                if($scope.form.road_id) {
                                    $('.select-roads').val($scope.form.road_id).trigger('change');

                                    $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

                                    $scope.getRoadCost($scope.form.road_id);
                                }


                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                } else if(obj.warehouse_import_request_id) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/warehouse/warehouse_imports/${obj.id}/getDataForShow`,
                        success: function(response) {
                            if (response.success) {
                                e.warehouse_import = response.data;
                                e.warehouse_import_id = response.data.id;

                                let warehouse_imports = $scope.form.activities.map(function (a) {
                                    return a.warehouse_import;
                                });

                                const road_ids = arrayColumn(warehouse_imports, 'road_id').filter(item => item != null);

                                let unique = [...new Set(road_ids)];

                                if(road_ids.length != unique.length) {
                                } else {
                                    $scope.form.road_id = road_ids[0];
                                }

                                console.log($scope.form.road_id)

                                if($scope.form.road_id) {
                                    $('.select-roads').val($scope.form.road_id).trigger('change');

                                    $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

                                    $scope.getRoadCost($scope.form.road_id);
                                }

                                $scope.$applyAsync();
                            } else {
                                toastr.error(response.message);
                            }
                        }
                    }, $scope);
                }
            };

            // thay đổi tuyến đường
            $scope.changeRoad = function () {
                // lấy cước 1 chiều từ bảng giá đang có hiệu lực
                $scope.getRoadCost($scope.form.road_id)
            }

            $scope.getRoadCost = function(roadId) {
                $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);
                if (!roadId) {
                    return;
                }
                if($scope.form.is_two_way) {
                    $scope.form.total_km_rated = $scope.form.road.km * 2;
                } else {
                    $scope.form.total_km_rated = $scope.form.road.km;
                }

                $scope.form.total_km_actual = $scope.form.road.km;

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

                            setTimeout(() => {
                                // $scope.form.changeTotalCostTransition();
                            });
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }

            $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);


            $scope.getRoadCost($scope.form.road_id);

            // thay đổi tải trọng tính cước, lấy đơn giá cước vuot trội trong bảng gia hiệu lực
            // dựa vào loại xe và tải trọng tính cước
            $scope.changePayload = function () {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('price-list-valid-delivery.getExtraPrice') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        vehicle_category_id: $scope.form.vehicle_category_id,
                        vehicle_payload_id: $scope.form.vehicle_payload_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.priceListDeliveryVehiclePayload = response.data;
                            console.log( $scope.priceListDeliveryVehiclePayload);
                        } else {
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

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


        })
    </script>
@endsection
