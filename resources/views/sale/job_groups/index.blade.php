@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #job_group_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý danh sách nhóm công việc
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('job_groups') }}
@endsection
@section('content')
<div class="row" ng-controller="JobGroups" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createJobGroup" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="job_group_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Lĩnh vực</th>
                            <th>Chương</th>
                            <th>Nhóm công việc</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th>
                                <select class="form-control select2-dynamic" id="scope" ng-model="search.scope_id" ng-change="changeScope(search)">
                                    <option value="">Tất cả</option>
                                    <option ng-repeat="s in scopes" ng-value="s.id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control select2-dynamic" id="chapter" ng-model="search.chapter_id">
                                    <option value="">Tất cả</option>
                                    <option ng-repeat="c in availableChapter(search)" ng-value="c.id">
                                        <% c.name %>
                                    </option>
                                </select>
                            </th>
                            <th>
                                <input class="form-control input-text-search" type="text" id="name" />
                            </th>
                            <th></th>
                            <th></th>
                            <th>
                                <div style="width: 75px">
                                    <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editJobGroup" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editJobGroupForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa nhóm công việc</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Lĩnh vực</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="scope_id" ng-model="editingJobGroup.scope_id">
                                <option value="">Chọn lĩnh vực</option>
                                <option ng-repeat="s in scopes" ng-value="s.id" ng-selected="s.id == editingJobGroup.scope_id">
                                    <% s.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chương</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="chapter_id" ng-model="editingJobGroup.chapter_id">
                                <option value="">Chọn chương</option>
                                <option ng-repeat="s in availableChapter(editingJobGroup)" ng-value="s.id" ng-selected="s.id == editingJobGroup.chapter_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.chapter_id">
                                <strong>
                                    <% errors.chapter_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên nhóm công việc</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="editingJobGroup.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading.job_group">
                            <i class="fa fa-save" ng-if="!loading.job_group"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.job_group"></i>
                            Lưu
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.job_group"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="createJobGroup" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới nhóm công việc</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Lĩnh vực</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="scope_id" ng-model="newGroup.scope_id" ng-change="changeScope(newGroup)">
                            <option value="">Chọn lĩnh vực</option>
                            <option ng-repeat="s in scopes" ng-value="s.id">
                                <% s.name %>
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chương</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="chapter_id" ng-model="newGroup.chapter_id">
                            <option value="">Chọn chương</option>
                            <option ng-repeat="s in availableChapter(newGroup)" ng-value="s.id" ng-selected="s.id == newGroup.chapter_id">
                                <% s.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.chapter_id">
                            <strong>
                                <% errors.chapter_id[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên nhóm công việc</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-model="newGroup.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong>
                                <% errors.name[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-disabled="loading.job_group" ng-click="createJobGroup()">
                        <i class="fa fa-save" ng-if="!loading.job_group"></i>
                        <i class="fa fa-spinner fa-spin" ng-if="loading.job_group"></i>
                        Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.job_group"><i class="fa fa-remove"></i> Hủy</button>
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

<script>
    var tableElement = $('#job_group_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('job_group.searchData') !!}',
                data: function (d) {
                    d.name = $('#name').val();
                    d.scope = $('#scope').val();
                    d.chapter = $('#chapter').val();
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {
                    data: 'chapter', orderable: false,
                    render: function(data) {
                        return (data && data.scope) ? data.scope.name : '';
                    }
                },
                {
                    data: 'chapter', orderable: false,
                    render: function(data) {
                        return data ? data.name : '';
                    }
                },
                {data: 'name'},
                {data: 'updated_by'},
                {data: 'updated_at'},
                {data: 'action', orderable: false}
            ],
        });

        $(document).on('keyup', '.input-text-search', function(event) {
            if (event.keyCode == 13) table.draw();
        })

        $(document).on('click', '#search-button', function() {
            table.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            $('#name').val('');
            $('#scope').val('');
            $('#chapter').val('');
            $('.select2-dynamic').trigger('change');
            table.draw();
        })

        $('#editJobGroup .select2-edit').select2({
            dropdownParent: $('#editJobGroup .modal-content')
        });

        $('#createJobGroup .select2-create').select2({
            dropdownParent: $('#createJobGroup .modal-content')
        });

        app.controller('JobGroups', function ($scope, $http) {
            $scope.editingJobGroup = {};
            $scope.newGroup = {};
            $scope.loading = {};
            $scope.search = {};
            $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
            $scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());

            $scope.availableChapter = function(obj) {
                if (!obj.scope_id) return [];
                return $scope.chapters.filter(val => val.scope_id == obj.scope_id);
            }

            $scope.changeScope = function(obj) {
                obj.chapter_id = '';
                $scope.$applyAsync();
            }

            $('#job_group_list').on('click', '.edit', function () {
                let data = table.row($(this).parents('tr')).data();
                $scope.editingJobGroup = {...data, scope_id: data.chapter.scope_id};
                $scope.errors = null;
                $scope.$apply();
                $('#editJobGroup').modal('show');
                setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            });

            $('#editJobGroupForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/sale/job_groups/" + $scope.editingJobGroup.id;
                var data = $('#editJobGroupForm').serialize();
                $scope.loading.job_group = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editJobGroup').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.job_group = false;
                    $scope.$apply();
                });
            })

            $scope.createJobGroup = function() {
                var url = "{!! route('job_group.store') !!}";
                $scope.loading.job_group = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.newGroup,
                    success: function(response) {
                        if (response.success) {
                            $('#createJobGroup').modal('hide');
                            toastr.success(response.message);
                            table.ajax.reload();
                            $scope.errors = null;
                            $scope.newGroup = null;
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.job_group = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('hidden.bs.modal', "#editJobGroup", function() {
                $scope.editingJobGroup = null;
				setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            })
        })
</script>
@include('partials.confirm')
@endsection
