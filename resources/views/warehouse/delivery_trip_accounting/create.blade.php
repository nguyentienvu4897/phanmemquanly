@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập phiếu hạch toán chuyến xe chở hàng
@endsection

@section('content')
    <div ng-controller="DeliveryTripAccounting">
        @include('warehouse.delivery_trip_accounting.form')

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit || ! formDeliveryTrip">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>


            <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || ! formDeliveryTrip">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và duyệt
            </button>

            <a href="{{ route('delivery-trip-accounting.index') }}?type=all" class="btn btn-danger btn-cons">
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
    @include('partials.classes.warehouse.DeliveryTripActivity')
    @include('partials.classes.warehouse.DeliveryTrip')
    @include('warehouse.delivery_trip_accounting.DeliveryTripAccounting')
    @include('warehouse.delivery_trip_accounting.DeliveryTripAccountingActivity')
    <script>
        let role_by_company_current = true;
        app.controller('DeliveryTripAccounting', function ($scope, $http, $sce, $rootScope) {
            $scope.searchDeliveryTrip = new BaseSearchModal({
                title: "Chuyến xe",
                ajax: {
                    url: "{!! route('deliveryTrip.searchData') !!}",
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
            $scope.type = 1;
            $scope.chooseDeliveryTrip = function(parent) {
                $.ajax({
                    type: 'GET',
                    url: '/admin/warehouse/delivery_trips/'+parent.id+'/getData',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    },
                    success: function(response) {
                        $scope.priceList = response.priceList;
                        $scope.priceListDeliveryVehiclePayload = response.priceListDeliveryVehiclePayload;
                        $scope.type = response.type;
                        $scope.formDeliveryTrip = new DeliveryTrip(response.data);

                        $scope.formDeliveryTrip.activities = [
                            ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            // ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.warehouse_export_request.product_export_request.sum_amount_allocated_after_vat})),
                            // ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.warehouse_import_request.product_import_request.sum_amount_after_extra_after_vat})),
                        ];

                        let km_approved = response.data.km_approved;
                        if (parseInt(km_approved ?? 0) <= 0) {
                            if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.total_km_rated)) {
                                km_approved = response.data.total_km_suggest;
                            } else {
                                km_approved = 0;
                            }
                        }
                        $scope.form = new DeliveryTripAccounting({delivery_trip_id: response.data.id, delivery_tax_included: response.data.delivery_tax_included, is_sent: response.data.is_sent, sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved, type: response.type});
                        $scope.form.is_two_way = $scope.formDeliveryTrip.is_two_way;
                        $scope.form.activities = [
                            ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                        ];

                        $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                        if ($scope.type !== 3) {
                            $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                        }
                        $scope.getNameDriver($scope.formDeliveryTrip.company_driver_id);
                        let congLaixe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);

                        if(congLaixe) {
                            $scope.ve_cau_duong_cong_thuc = congLaixe.ve_cau_duong_ct;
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

            @include('warehouse.delivery_trip_accounting.formJs')

            $scope.loading = {};
            $scope.submit = function(status) {
                $scope.loading.submit = true;

                let data = $scope.form.submit_data;
                data.congLaiXe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);

                if(! data.congLaiXe && $scope.formDeliveryTrip.company_driver_id) {
                    toastr.warning("Không tìm thấy xe, trọng tải tuyến đường phù hợp trong công thức vận chuyển");
                    $scope.loading.submit = false;
                    $scope.$applyAsync();

                    return;
                }

                data.delivery_recipe = $scope.formDeliveryTrip.delivery_recipe;
                data.status = status;

                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });

                if($scope.form.sum_transition_cost != $scope.formDeliveryTrip.cost_need_allocation) {
                    toastr.warning("Tổng cước đã chia không bằng tổng cước vận chuyển thực tế");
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
                                    url: "{{ route('delivery-trip-accounting.store') }}",
                                    headers: {
                                        'X-CSRF-TOKEN': CSRF_TOKEN
                                    },
                                    processData: false,
                                    contentType: false,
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
                            } else {
                                $scope.loading.submit = false;
                                $scope.$applyAsync();
                            }
                        })
                    } else {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('delivery-trip-accounting.store') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            processData: false,
                            contentType: false,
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
                } else {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('delivery-trip-accounting.store') }}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        processData: false,
                        contentType: false,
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


            }

            $scope.addition_attachments = [];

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

            if (getParam('delivery_trip_id')) {
                let delivery_trip_id = getParam('delivery_trip_id');
                    $.ajax({
                        type: 'GET',
                        url: '/admin/warehouse/delivery_trips/'+delivery_trip_id+'/getData',
                        headers: {
                            'X-CSRF-TOKEN': '{{csrf_token()}}'
                        },
                        success: function(response) {
                            $scope.priceList = response.priceList;
                            $scope.priceListDeliveryVehiclePayload = response.priceListDeliveryVehiclePayload;
                            $scope.type = response.type;
                            $scope.formDeliveryTrip = new DeliveryTrip(response.data);


                            $scope.formDeliveryTrip.activities = [
                                ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                                ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            ];
                            let km_approved = response.data.km_approved;

                            console.log(km_approved)
                            console.log(response.data.total_km_rated)
                            if (parseInt(km_approved ?? 0) <= 0) {
                                if (parseInt(response.data.total_km_suggest) <= parseInt(response.data.total_km_rated)) {
                                    km_approved = response.data.total_km_suggest;

                                    console.log('km: '+ km_approved)

                                } else {
                                    km_approved = 0;
                                }
                            }

                            $scope.form = new DeliveryTripAccounting({delivery_trip_id: response.data.id, delivery_tax_included: response.data.delivery_tax_included, is_sent: response.data.is_sent, sender_id: response.data.sender_id, sent_note: response.data.sent_note, km_approved: km_approved, type: response.type});

                            $scope.form.is_two_way = $scope.formDeliveryTrip.is_two_way;

                            $scope.form.activities = [

                                ...(response.data.warehouse_exports || []).map(val => ({...val, warehouse_export_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                                ...(response.data.warehouse_imports || []).map(val => ({...val, warehouse_import_id: val.id, cost_contract: val.firm_contract ? val.firm_contract.total_after_vat : (val.wr_service_contract ? val.wr_service_contract.firm_contract : 0) })),
                            ];

                            if ($scope.type !== 3) {
                                $scope.getRoadCost($scope.formDeliveryTrip.road_id);
                            }

                            $scope.form.activities.forEach((val, index) => {
                                if ( $scope.form.is_two_way) {
                                    // Khoảng cách 1 chiều <=30 km (Hoặc khoảng cách 2 chiều <=60 km)
                                    if ( (Number($scope.form.total_km_actual * 2) <= Number($scope.form.config.company_pay_km * 2))) {
                                        // phiếu xuất kho tích vào ô cồng kềnh hàng hóa và giá trị hợp đồng nhỏ hơn < config theo cty
                                        if(val.is_bulky && Number(val.cost_contract) >= Number($scope.form.config.pay_value_order)) {
                                            val.is_company_sp = true;
                                        } else {
                                            val.is_company_sp = false;
                                        }

                                    }
                                } else {
                                    if ( (Number($scope.form.total_km_actual) <= Number($scope.form.config.company_pay_km))) {
                                        console.log(val)
                                        // phiếu xuất kho tích vào ô cồng kềnh hàng hóa và giá trị hợp đồng nhỏ hơn < config theo cty
                                        if(val.is_bulky && Number(val.cost_contract) >= Number($scope.form.config.pay_value_order)) {
                                            val.is_company_sp = true;
                                        } else {
                                            val.is_company_sp = false;
                                        }

                                    }
                                }


                                if(val.is_company_sp) {
                                    setTimeout(() => {
                                        $('.select-work-'+index).val('').trigger('change');
                                    });
                                } else {
                                    setTimeout(() => {
                                        $('.select-work-'+index).val(10).trigger('change');
                                    });
                                    val.work_id = 10;
                                }
                            });
                            //

                            $scope.formDeliveryTrip.road = $scope.formDeliveryTrip.roads.find(val => val.id == $scope.formDeliveryTrip.road_id);
                            $scope.getNameDriver($scope.formDeliveryTrip.company_driver_id);
                            let congLaixe = $scope.getInfoLaixe($scope.formDeliveryTrip.road_id);

                            if(congLaixe) {
                                $scope.ve_cau_duong_cong_thuc = congLaixe.ve_cau_duong_ct;
                            }

                            console.log($scope.formDeliveryTrip.total_cost_transition)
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
