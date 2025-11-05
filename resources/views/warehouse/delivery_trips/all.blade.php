@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý chuyến xe
@endsection

@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="Vehicle">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Từ ngày" ng-model="startDate"/>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control mb-1 date" type="text" placeholder="Đến ngày" ng-model="endDate"/>
                            </div>
                            <div class="col-md-6">
                                <button id="search" class="btn btn-info"><i class="fa fa-search"></i> Tìm kiếm</button>
                                @if ($type != 'accounting')
                                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createDeliveryTripModal" class="btn btn-info" ng-click="errors = null">
                                        <i class="fa fa-plus"></i> Thêm mới
                                    </a>
                                @endif

                                <button data-href="{{ route('deliveryTrip.exportList') }}" class="btn btn-primary export-list">
                                    <i class="fa fa-file-excel-o"></i> Xuất Excel
                                </button>
                                <button data-href="{{ route('deliveryTrip.printList') }}" class="btn btn-primary print-list"><i class="fa fa-print"></i> In</button>
                            </div>

                        </div>
                        <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số phiếu</th>
                                <th>Chuyến xe</th>
                                <th>BSX</th>
                                <th>Nhà cung cấp</th>
                                <th>Phiếu</th>
                                <th>Trạng thái</th>
                                <th>Người tạo</th>
                                <th>Ngày tạo</th>
                                <th>Ngày duyệt</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <thead class="search-column">
                            <tr id="search-header">
                                <th></th>
                                <th class="text-search" data-column="code"></th>
                                <th class="text-search" data-column="name"></th>
                                <th class="select-search" data-column="vehicle_id"></th>
                                <th class="select-search" data-column="supplier"></th>
                                <th class="text-search" data-column="warehouse_export"></th>
                                <th class="select-search" data-column="status"></th>
                                <th class="select-search" data-column="created_by"></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form action="#" method="POST" role="form" id="editForm">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="semi-bold">Sửa</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="form-label">Xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2-in-modal" ng-model="editing.vehicle_id" name="vehicle_id">
                                        <option value="">Chọn xe</option>
                                        <option ng-repeat="v in vehicles" value="<% v.id %>" ng-selected="v.id == editing.vehicle">
                                            <% v.is_tanphat ? 'TP' : v.supplier.code %> - <% v.payload.name %> - <% v.license_plate.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.vehicle_id[0] %></strong>
                                </span>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="submit()"><i class="fa fa-save"></i> Lưu</button>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                                    </button>
                                </div>

                            </div>
                            <!-- /.modal-content -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @include('partials.sale.createDeliveryTrip')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        column_data = {
            created_by: @json(\App\Employee::getAll()),
            vehicle_id: @json(\App\Model\Common\Vehicle::getForSelect()).map(val => ({...val, name: val.license_plate.name})),
            status: [{id: 2, name: "Đang tạo"}, {id: 1, name: "Chờ hạch toán"}, {id: 3, name: "Đã hạch toán"}, {id: 5, name: "Đang hạch toán"}, {id: 4, name: "Đang chạy"}, {id: 6, name: "Không duyệt"}],
            supplier: @json(\App\Model\Sale\Supplier::getForSelect()),
        };
        var datatable;
        app.controller('Vehicle', function ($scope, $http) {
            $scope.editing = {};
            $scope.vehicles = @json(\App\Model\Common\Vehicle::getForSelect());
            $('#table-list').on('click', '.edit', function () {
                $scope.editing = datatable.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$applyAsync();
                setTimeout(() => {
                    $('.select2-in-modal').trigger('change');
                })
                $('#editModal').modal('show');
            });

            $scope.submit = function () {
                var url = "/admin/warehouse/delivery_trips/" + $scope.editing.id;
                var data = $('#editForm').serialize();
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            $('#editModal').modal('hide');
                            datatable.ajax.reload();
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            initSearchColumn('table-list');
            var tableElement = $('#table-list');
            datatable = tableElement.DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: '{!! route('deliveryTrip.searchData') !!}',
                    data: function (d) {
                        mergeSearch(d);
                        d.startDate = $scope.startDate ? moment($scope.startDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                        d.endDate = $scope.endDate ? moment($scope.endDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                        d.type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false},
                    {data: 'code'},
                    {data: 'name'},
                    {
                        data: 'license_plate', orderable: false,
                        render: function(data) {
                            return data.name;
                        }
                    },
                    {data: 'supplier'},

                    {data: 'warehouse_exports', orderable: false},
                    {data: 'status'},
                    {data: 'created_by'},
                    {data: 'created_at'},
                    {data: 'approved_time'},
                    {data: 'action', orderable: false},
                ],
                initComplete: datatableInitComplete(),
                drawCallback: function() {
                    saveSearch(datatable);
                }
            });

            $(document).on('click', '#search-button, #search', function() {
                datatable.draw();
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.search);
            })

            $(document).on('click', '.print-list', function (event) {
                // let status = $scope.checkConditionSearch();
                // if (!status) {
                //     toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                //     return;
                // }
                let startDate =  $scope.startDate ? moment($scope.startDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                let endDate = $scope.endDate ? moment($scope.endDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                $scope.search = {
                    startDate : startDate,
                    endDate : endDate,
                }

                window.open($(this).data('href') + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-list', function (event) {
                let startDate =  $scope.startDate ? moment($scope.startDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                let endDate = $scope.endDate ? moment($scope.endDate, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
                $scope.search = {
                    startDate : startDate,
                    endDate : endDate,
                }

                window.location.href = $(this).data('href') + "?" + $.param($scope.search);
            })

        })
    </script>
    @include('partials.confirm')
@endsection
