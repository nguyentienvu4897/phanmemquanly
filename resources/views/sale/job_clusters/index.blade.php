@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #job_cluster_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý danh sách cụm công việc
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('job_clusters') }}
@endsection
@section('content')
<div class="row" ng-controller="JobClusters" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createJobCluster" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="job_cluster_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Lĩnh vực</th>
                            <th>Chương</th>
                            <th>Nhóm công việc</th>
                            <th>Cụm công việc</th>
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
                                <select class="form-control select2-dynamic" id="chapter" ng-model="search.chapter_id" ng-change="changeChapter(search)">
                                    <option value="">Tất cả</option>
                                    <option ng-repeat="s in availableChapter(search)" ng-value="s.id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control select2-dynamic" id="group" ng-model="search.group_id">
                                    <option value="">Tất cả</option>
                                    <option ng-repeat="s in availableGroup(search)" ng-value="s.id">
                                        <% s.name %>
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
    <div class="modal fade" id="editJobCluster" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editJobClusterForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa cụm công việc</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Lĩnh vực</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="scope_id" ng-model="editingJobCluster.scope_id">
                                <option value="">Chọn lĩnh vực</option>
                                <option ng-repeat="s in scopes" ng-value="s.id" ng-selected="s.id == editingJobCluster.scope_id">
                                    <% s.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chương</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="chapter_id" ng-model="editingJobCluster.chapter_id">
                                <option value="">Chọn chương</option>
                                <option ng-repeat="s in availableChapter(editingJobCluster)" ng-value="s.id" ng-selected="s.id == editingJobCluster.chapter_id">
                                    <% s.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nhóm công việc</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="group_id" ng-model="editingJobCluster.group_id">
                                <option value="">Chọn nhóm</option>
                                <option ng-repeat="s in availableGroup(editingJobCluster)" ng-value="s.id" ng-selected="s.id == editingJobCluster.group_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.group_id">
                                <strong>
                                    <% errors.group_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên cụm công việc</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="editingJobCluster.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading.job_cluster">
                            <i class="fa fa-save" ng-if="!loading.job_cluster"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.job_cluster"></i>
                            Lưu
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.job_cluster"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="createJobCluster" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới cụm công việc</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Lĩnh vực</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="scope_id" ng-model="newCluster.scope_id" ng-change="changeScope(newCluster)">
                            <option value="">Chọn lĩnh vực</option>
                            <option ng-repeat="s in scopes" ng-value="s.id">
                                <% s.name %>
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chương</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="chapter_id" ng-model="newCluster.chapter_id" ng-change="changeChapter(newCluster)">
                            <option value="">Chọn chương</option>
                            <option ng-repeat="s in availableChapter(newCluster)" ng-value="s.id" ng-selected="s.id == newCluster.chapter_id">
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
                        <label class="form-label">Nhóm công việc</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" name="group_id" ng-model="newCluster.group_id">
                            <option value="">Chọn nhóm</option>
                            <option ng-repeat="s in availableGroup(newCluster)" ng-value="s.id" ng-selected="s.id == newCluster.group_id">
                                <% s.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.group_id">
                            <strong>
                                <% errors.group_id[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên cụm công việc</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="name" ng-model="newCluster.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong>
                                <% errors.name[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-disabled="loading.job_cluster" ng-click="createJobCluster()">
                        <i class="fa fa-save" ng-if="!loading.job_cluster"></i>
                        <i class="fa fa-spinner fa-spin" ng-if="loading.job_cluster"></i>
                        Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.job_cluster"><i class="fa fa-remove"></i> Hủy</button>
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
    var tableElement = $('#job_cluster_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('job_cluster.searchData') !!}',
                data: function (d) {
                    d.name = $('#name').val();
                    d.scope = $('#scope').val();
                    d.chapter = $('#chapter').val();
                    d.group = $('#group').val();
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {
                    data: 'group', orderable: false,
                    render: function(data) {
                        return (data && data.chapter && data.chapter.scope) ? data.chapter.scope.name : '';
                    }
                },
                {
                    data: 'group', orderable: false,
                    render: function(data) {
                        return (data && data.chapter) ? data.chapter.name : '';
                    }
                },
                {
                    data: 'group', orderable: false,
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
            $('#group').val('');
            $('.select2-dynamic').trigger('change');
            table.draw();
        })

        $('#editJobCluster .select2-edit').select2({
            dropdownParent: $('#editJobCluster .modal-content')
        });

        $('#createJobCluster .select2-create').select2({
            dropdownParent: $('#createJobCluster .modal-content')
        });

        app.controller('JobClusters', function ($scope, $http) {
            $scope.editingJobCluster = {};
            $scope.newCluster = {};
            $scope.loading = {};
            $scope.search = {};
            $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
            $scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());
            $scope.groups = @json($groups);

            $scope.availableChapter = function(obj) {
                if (!obj.scope_id) return [];
                return $scope.chapters.filter(val => val.scope_id == obj.scope_id);
            }

            $scope.changeScope = function(obj) {
                obj.chapter_id = '';
                obj.group_id = '';
                $scope.$applyAsync();
            }

            $scope.availableGroup = function(obj) {
                if (!obj.scope_id || !obj.chapter_id) return [];
                return $scope.groups.filter(val => val.chapter_id == obj.chapter_id);
            }

            $scope.changeChapter = function(obj) {
                obj.group_id = '';
                $scope.$applyAsync();
            }

            $('#job_cluster_list').on('click', '.edit', function () {
                let data = table.row($(this).parents('tr')).data();
                $scope.editingJobCluster = {...data, scope_id: data.group.chapter.scope_id, chapter_id: data.group.chapter_id};
                $scope.errors = null;
                $scope.$apply();
                $('#editJobCluster').modal('show');
                setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            });

            $('#editJobClusterForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/sale/job_clusters/" + $scope.editingJobCluster.id;
                var data = $('#editJobClusterForm').serialize();
                $scope.loading.job_cluster = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editJobCluster').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.job_cluster = false;
                    $scope.$apply();
                });
            })

            $scope.createJobCluster = function() {
                var url = "{!! route('job_cluster.store') !!}";
                $scope.loading.job_cluster = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.newCluster,
                    success: function(response) {
                        if (response.success) {
                            $('#createJobCluster').modal('hide');
                            toastr.success(response.message);
                            table.ajax.reload();
                            $scope.errors = null;
                            $scope.newCluster = null;
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.job_cluster = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('hidden.bs.modal', "#editJobCluster", function() {
                $scope.editingJobCluster = null;
                $scope.$applyAsync();
				setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            })
        })
</script>
@include('partials.confirm')
@endsection