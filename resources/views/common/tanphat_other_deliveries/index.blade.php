@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách công thức vận chuyển khác
@endsection

@section('content')
<div class="row" ng-controller="Common">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createModal" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Công ty</th>
                            <th>Định mức công lái xe</th>
                            <th>Xăng xe</th>
                            <th>Hao mòn</th>
                            <th>Mãi lộ</th>
                            <th>Người sửa gần nhất</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="select-search" data-column="company"></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="updated_by"></th>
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Sửa</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Công ty</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-in-modal" ng-model="editing.company_id">
                            <option value="">Chọn công ty</option>
                            <option ng-repeat="c in editing.companies" value="<% c.id %>" ng-selected="c.id == editing.company_id">
                                <% c.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.company_id[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Định mức công lái xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="editing.driver_salary">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.driver_salary[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Xăng xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="number" ng-model="editing._fuel">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.fuel[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hao mòn</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="editing.depreciation">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.depreciation[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mãi lộ</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="editing.bribery_cost">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.bribery_cost[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="edit()">
                        <i class="fa fa-save"></i> Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                        <i class="fa fa-remove"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Tạo</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Công ty</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-in-modal" ng-model="form.company_id">
                            <option value="">Chọn công ty</option>
                            <option ng-repeat="c in form.companies" value="<% c.id %>" ng-selected="c.id == form.company_id">
                                <% c.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.company_id[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Định mức công lái xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="form.driver_salary">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.driver_salary[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Xăng xe</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="number" ng-model="form._fuel">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.fuel[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hao mòn</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="form.depreciation">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.depreciation[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mãi lộ</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" ng-model="form.bribery_cost">
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>
                                <% errors.bribery_cost[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="create()">
                        <i class="fa fa-save"></i> Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                        <i class="fa fa-remove"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.common.TanPhatOtherDelivery')
<script>
    column_data = {
            updated_by: @json(\App\Employee::getAll()),
            company: @json(\App\Model\Common\Company::getForSelect())
        }
        initSearchColumn('table-list');
        var tableElement = $('#table-list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('tanPhatOtherDelivery.searchData') !!}',
                data: function(d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'company', orderable: false},
                {data: 'driver_salary'},
                {data: 'fuel'},
                {data: 'depreciation'},
                {data: 'bribery_cost'},
                {data: 'updated_by'},
                {data: 'action', orderable: false},
            ],
            initComplete: datatableInitComplete()
        });
        app.controller('Common', function ($scope, $http) {
            $scope.editing = {};
            $scope.form = new TanPhatOtherDelivery({});

            $('#table-list').on('click', '.edit', function () {
                $scope.editing = new TanPhatOtherDelivery(datatable.row($(this).parents('tr')).data());
                $scope.errors = null;
                $scope.$apply();
                $('#editModal').modal('show');
            });

            $scope.edit = function() {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "/admin/tanphat_other_deliveries/" + $scope.editing.id,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.editing.submit_data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            datatable.ajax.reload();
                            $scope.errors = null;
                            $('#editModal').modal('hide');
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

            $scope.create = function() {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('tanPhatOtherDelivery.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.form.submit_data,
                    success: function(response) {
                        if (response.success) {
                            $scope.form = new TanPhatOtherDelivery({});
                            toastr.success(response.message);
                            datatable.ajax.reload();
                            $scope.errors = null;
                            $('#createModal').modal('hide');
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
        })
</script>
@include('partials.confirm')
@endsection