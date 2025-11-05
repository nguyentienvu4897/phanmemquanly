@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý Chuyên ngành
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('majors') }}
@endsection
@section('content')
<div class="row" ng-controller="Majors" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createMajor" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                    <a href="{{ route('majors.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('majors.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('majors.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="majors_list">
                    <thead>
                        <th>STT</th>
                        <th>Tên</th>
                        <th>Người tạo</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="status"></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editMajor" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editMajorForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa chuyên ngành</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên chuyên ngành</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Tài chính kế toán"</span>
                            <input class="form-control" type="text" name="name" ng-model="editingMajor.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description" ng-model="editingMajor.description">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" name="status" ng-model="editingMajor.status_value" ng-class="{'is-invalid': errors && errors.status}">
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
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                            <i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
    </div>

    <div class="modal fade" id="createMajor" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createMajorForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới chuyên ngành</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên Chuyên ngành</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Tài chính kế toán"</span>
                            <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description" ng-model="editingMajor.description">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                            <i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>
</div>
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
        $('#majors_list .search-column th').each(function () {
            if ($(this).hasClass("text-search"))
                $(this).html('<input class="form-control" type="text" />');
            else if ($(this).hasClass("select-search"))
                $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
            else $(this).html('');
        });
        var tableElement = $('#majors_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('majors.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'created_by', orderable: false},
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
                {data: 'action', orderable: false},
                {data: 'description', visible: false},
                {data: 'status_value', visible: false},
            ],
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }],
            initComplete: function () {
                this.api().columns().every(function () {
                    var column = this;
                    var select = $(`#majors_list .search-column th:eq(${this.index()}) select`);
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
                    $(`#majors_list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
                        if (column.search() !== this.value) {
                            column
                                .search(this.value)
                                .draw();
                        }
                    });
                });
            }
        });
        app.controller('Majors', function ($scope, $http) {
            $scope.editingMajor = {};

            $('#majors_list').on('click', '.edit', function () {
                $scope.editingMajor = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editMajor').modal('show');
            });

            $('#editMajorForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/majors/" + $scope.editingMajor.id;
                var data = $('#editMajorForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editMajor').modal('hide');
                        document.getElementById("editMajorForm").reset();
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                });
            })
            $('#createMajorForm').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('majorStore') !!}";
                var data = $('#createMajorForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#createMajor').modal('hide');
                        document.getElementById("createMajorForm").reset();
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                });
            })


        })
</script>
@include('partials.confirm')
@endsection