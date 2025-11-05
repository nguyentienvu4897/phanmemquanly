@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .select2-dropdown {
        z-index: 10000;
    }
</style>
@endsection
@section('title')
Danh mục vụ việc
@endsection
@section('content')
<div class="row" ng-controller="Work" ng-cloak>
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool padding-15 text-right">
{{--					<a data-toggle="modal" href="javascript:void(0)"--}}
{{--                        class="btn btn-info" ng-click="onAdd()">--}}
{{--                        <i class="fa fa-plus"></i> Thêm mới--}}
{{--                    </a>--}}
				</div>
				<table id="table-list">

                </table>
            </div>
        </div>
    </div>


    <div class="modal fade" id="form-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            <% editing.id ? 'Chỉnh sửa vụ việc' : 'Thêm mới vụ việc' %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mã vụ việc</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="editing.code" ng-class="{'is-invalid': errors && errors.code}" ng-disabled="! checkHasAccounting">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                <strong>
                                    <% errors.code[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên vụ việc</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="editing.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="editing.note"  ng-class="{'is-invalid': errors && errors.note}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                <strong>
                                    <% errors.note[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="editing.status">
                                <option value="1">Hoạt động</option>
                                <option value="2">Khóa</option>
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
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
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
    let table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('works.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', orderable: false, title: "Mã vụ việc"},
            {data: 'name', orderable: false, title: "Tên vụ việc"},
			{data: 'note', orderable: false, title: "Ghi chú"},
			{data: 'status-html', orderable: false, title: "Trạng thái"},
			{data: 'created_by', orderable: false, title: "Người tạo"},
			{data: 'created_at', orderable: false, title: "Ngày lập"},
			{data: 'updated_by', orderable: false, title: "Người cập nhật"},
			{data: 'updated_at', orderable: false, title: "Ngày cập nhật"},
			{data: 'action', orderable: false, title: "Hành động"},
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã vụ việc"},
            {data: 'name', search_type: "text", placeholder: "Tên vụ việc"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
            {
                data: 'updated_by', search_type: "select", placeholder: "Người cập nhật",
                column_data: EMPLOYEES
            },
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: [
                    {'id': 1, 'name': 'Hoạt động'},
                    {'id': 2, 'name': 'Khóa'}
                ]
            },
		],
        create_link: '#'
	}).datatable;

    app.controller('Work', function ($scope, $http) {
        $scope.editing = {
            code: '',
            name: '',
            note: '',
            status: '1',
        };
        $scope.checkHasAccounting = false;

        $scope.clearData = () => {
            for(const item in $scope.editing) {
                $scope.editing[item] = '';
            }
            $scope.errors = null;
        }

        $scope.mappingData = (data, dataNew) => {
            for(let key in data) {
                data[key] = dataNew[key]
            }
            return data;
        }

        $(document).on('click', '.btn-add', function () {
            $scope.checkHasAccounting = true;
            $scope.onAdd();
            $scope.editing = {...$scope.editing, status: '1'};
            $scope.$applyAsync();
        })

        $scope.onAdd = () => {
            $scope.clearData();
            $('#form-modal').modal('show');
        }

        $('#table-list').on( 'click', '.edit', function () {
            $scope.clearData();
            let dataEdit = table.row( $(this).parents('tr') ).data();
            $scope.editing = {
                ...$scope.mappingData($scope.editing, dataEdit),
                id: dataEdit.id,
            };

            let url = "/admin/accounting/works/" + $scope.editing.id + "/checkHasAccounting";
            $.ajax({
                url: url,
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function (response) {
                    $scope.checkHasAccounting = response.data;
                },
                error: function () {
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });

            console.log(dataEdit);
            $scope.$applyAsync();
            $('#form-modal').modal('show');
        });

        $('#form').submit(function(e) {
            e.preventDefault();

            let url = $scope.editing.id ? "/admin/accounting/works/" + $scope.editing.id : "{!! route('works.store') !!}";
            let method = $scope.editing.id ? 'put' : 'post';

            $scope.loading = true;
            $scope.$applyAsync();
            $.ajax({
                url: url,
                type: method,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.editing,
                success: function(response) {
                    if (response.success) {
                        $('#form-modal').modal('hide');
                        $scope.editing.id  ? table.draw(false) : table.draw();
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
                    $scope.$applyAsync();
                }
            });
        })
    })
</script>
@include('partials.confirm')
@endsection
