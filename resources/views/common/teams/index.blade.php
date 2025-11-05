@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #teams_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý Tổ
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('teams') }}
@endsection
@section('content')
<div class="row" ng-controller="Parts" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="javascript:void(0)" class="btn btn-info" ng-click="createTeam()">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                    <a href="{{ route('teams.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('teams.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('teams.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="teams_list">

                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editTeam" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editTeamForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa tổ</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên tổ</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Tổ bảo vệ"</span>
                            <input class="form-control" type="text" name="name" ng-model="editingTeam.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chọn phòng ban</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Phòng hành chính"</span>
                            <select class="form-control select2-edit" name="department_id" ng-model="editingTeam.department_id">
                                <option ng-repeat="d in departments" ng-value="d.id" ng-selected="d.id == editingTeam.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_id">
                                <strong>
                                    <% errors.department_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chọn bộ phận</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Bộ phận kỹ thuật bảo hành"</span>
                            <select class="form-control select2-edit" name="part_id" ng-model="editingTeam.part_id">
                                <option ng-repeat="part in availabeParts()" ng-value="part.id" ng-selected="editingTeam.part_id == part.id">
                                    <% part.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part">
                                <strong>
                                    <% errors.part[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text" name="telephone" ng-model="editingTeam.telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                <strong>
                                    <% errors.telephone[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description" ng-model="editingTeam.description">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" name="status" ng-model="editingTeam.status_value" ng-class="{'is-invalid': errors && errors.status}">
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

    <div class="modal fade" id="createTeam" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createTeamForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới tổ</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên tổ</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Tổ tạp vụ"</span>
                            <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chọn phòng ban</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Phòng hành chính"</span>
                            <select class="form-control select2-create" name="department_id" ng-model="editingTeam.department_id">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="d in departments" ng-value="d.id" ng-selected="editingTeam.department_id == d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_id">
                                <strong>
                                    <% errors.department_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chọn bộ phận</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Bộ phận kỹ thuật bảo hành"</span>
                            <select class="form-control select2-create" name="part_id" ng-model="editingTeam.part_id">
                                <option value="">Chọn bộ phận</option>
                                <option ng-repeat="part in availabeParts()" ng-value="part.id">
                                    <% part.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part_id">
                                <strong>
                                    <% errors.part_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text" name="telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                <strong>
                                    <% errors.telephone[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description">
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
    let table = new DATATABLE('teams_list', {
            ajax: {
                url: '{!! route('teams.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', title: 'Tên tổ'},
                {data: 'telephone', title: 'Số điện thoại'},
                @if($is_big_boss)
                {
                    data: 'part', orderable: false, title: 'Công ty',
                    render: function (data) {
                        return (data && data.department && data.department.company) ? data.department.company.name : '';
                    }
                },
                @endif
                {
                    data: 'part', orderable: false, title: 'Phòng ban',
                    render: function (data) {
                        return (data && data.department) ? data.department.name : '';
                    }
                },
                {
                    data: 'part', orderable: false, title: 'Bộ phận',
                    render: function (data) {
                        return data ? data.name : '';
                    }
                },
                {
                    data: 'status', title: 'Trạng thái',
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
                },
                {data: 'action', orderable: false, title: 'Hành động'}
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên tổ"},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]
                },
            ]
        }).datatable

        $(document).on('keyup', '.input-text-search', function(event) {
            if (event.keyCode == 13) table.draw();
        })

        $(document).on('click', '#search-button', function() {
            table.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            $('#name').val('');
            $('#status').val('');
            $('.select2-dynamic').trigger('change');
            table.draw();
        })

        app.controller('Parts', function ($scope, $http) {
            $scope.editingTeam = {};
            $scope.departments = @json($departments);
            $scope.parts = @json($parts);

            $scope.availabeParts = function () {
                if (!$scope.editingTeam.department_id) return [];
                return $scope.parts.filter(function (part) {
                    return part.department_id == $scope.editingTeam.department_id;
                });
            }

            $scope.createTeam = function () {
                $scope.editingTeam = {};
                $scope.errors = null;
                $('.select2-create').trigger('change');
                $('#createTeam').modal('show');
            }

            $('#teams_list').on('click', '.edit', function () {
                $scope.editingTeam = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('.select2-edit').trigger('change');
                $('#editTeam').modal('show');
            });

            $('#editTeamForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/teams/" + $scope.editingTeam.id;
                var data = $('#editTeamForm').serialize();
                $scope.loading = true;
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editTeam').modal('hide');
                        document.getElementById("editTeamForm").reset();
                        table.ajax.reload();
                        $scope.editingTeam = {};
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                });
            })
            $('#createTeamForm').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('teamStore') !!}";
                var data = $('#createTeamForm').serialize();
                $scope.loading = true;
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#createTeam').modal('hide');
                        document.getElementById("createTeamForm").reset();
                        table.ajax.reload();
                        $scope.editingTeam = {};
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                });
            })
            $('.select2-create').select2({
                dropdownParent: $('#createTeam .modal-content')
            });
            $('.select2-edit').select2({
                dropdownParent: $('#editTeam .modal-content')
            });
        })
</script>
@include('partials.confirm')
@endsection