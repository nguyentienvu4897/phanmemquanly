@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh sách Model
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('models') }}
@endsection
@section('content')
    <div class="row" ng-controller="Models" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createModel" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="model_list">
                        <thead>
                        <tr>
                            <th>Model</th>
                            <th>Trạng thái</th>
                            <th>Người cập nhật</th>
                            <th>Ngày cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                        </thead>
                        <thead class="search-column">
                        <tr id="search-header">
                            <th class="text-search"></th>
                            <th class="select-search" data-column="status"></th>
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
        <div class="modal fade" id="editModel" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editModelForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Model</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Model</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control uppercase" type="text" name="name" ng-model="editingModel.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingModel.status" ng-class="{'is-invalid': errors && errors.status}">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Khóa</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                <strong>
                                    <% errors.status[0] %>
                                </strong>
                            </span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading.model">
                                <i class="fa fa-save" ng-if="!loading.model"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.model"></i>
                                Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.model"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </form>
        </div>
    </div>
    @include('sale.product_infos.models.partials.createModel')
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        column_data = {
            status: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}],
        }
        $('#model_list .search-column th').each(function () {
            if ($(this).hasClass("text-search"))
                $(this).html('<input class="form-control" type="text" />');
            else if ($(this).hasClass("select-search"))
                $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
            else $(this).html('');
        });
        var tableElement = $('#model_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('pi-model.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'name'},
                {
                    data: 'status',
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
                },
                {data: 'created_by'},
                {data: 'created_at'},
                {data: 'action', orderable: false},
            ],
            initComplete: function () {
                this.api().columns().every(function () {
                    var column = this;
                    var select = $(`#model_list .search-column th:eq(${this.index()}) select`);
                    select.on('change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );

                        column
                            .search(val ? '^' + val + '$' : '', true, false)
                            .draw();
                    });
                    if (select.length && select.data('column')) {
                        select.append('<option value="">Tất cả</option>');
                        column_data[select.data('column')].forEach(function (el) {
                            select.append('<option value="' + el.id + '">' + el.name + '</option>');
                        });
                    }
                    $(`#model_list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
                        if (column.search() !== this.value) {
                            column
                                .search(this.value)
                                .draw();
                        }
                    });
                });
            }
        });
        app.controller('Models', function ($scope, $http) {
            $scope.editingModel = {};
            $scope.loading = {};

            $('#model_list').on('click', '.edit', function () {
                $scope.editingModel = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editModel').modal('show');
            });

            $('#editModelForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/sale/pi-models/" + $scope.editingModel.id;
                var data = $('#editModelForm').serialize();
                $scope.loading.model = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editModel').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.model = false;
                    $scope.$apply();
                });
            })
        })
    </script>
    @include('partials.confirm')
@endsection
