@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Quản lý phương tiện
@endsection

@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Common">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="editing.name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giá</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="price" ng-model="editing.price">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.price[0] %></strong>
                            </span>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading.submit" ng-click="submit()"><i class="fa fa-save"></i> Lưu</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.submit"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>

                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
        </div>

        <div class="modal fade" id="createTransportType" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="object.name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giá</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="price" ng-model="object.price">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.price[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading.submit" ng-click="create()"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.submit"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.common.TransportType')
<script>
    let datatable = new DATATABLE('table-list', {
		ajax: {
			url: "{!! route('TransportType.searchData') !!}",
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'name', title: "Tên"},
			{
				data: 'price',
				title: "Giá",
				render: function(data) {
					return Number(data).toLocaleString('en');
				}
			},
			{data: 'updated_by', title: "Người sửa gần nhất"},
			{data: 'updated_at', title: "Ngày sửa"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'name', search_type: "text", placeholder: "Tên"},
			{
				data: 'updated_by', search_type: "select", placeholder: "Người sửa gần nhất",
				column_data: EMPLOYEES
			},
		],
		create_modal: "createTransportType"
	}).datatable;

    app.controller('Common', function ($scope, $http) {
        $scope.loading = {};
        $scope.editing = new TransportType({});
        $scope.object = new TransportType();

        $('#table-list').on('click', '.edit', function () {
            $scope.editing = new TransportType(datatable.row($(this).parents('tr')).data());
            $scope.errors = null;
            $scope.$apply();
            $('#edit-modal').modal('show');
        });

        $scope.submit = function () {
            var url = "/admin/common/transport_types/" + $scope.editing.id + '/update';
            var data = $scope.editing.submit_data;
            $scope.loading.submit = true;
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#edit-modal').modal('hide');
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
                    $scope.loading.submit = false;
                    $scope.$apply();
                }
            });
        }

        $scope.create = function () {
            console.log(2345)
            $scope.loading.submit = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('TransportType.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.object.submit_data,
                success: function(response) {
                    if (response.success) {
                        $('#createTransportType').modal('hide');
                        $scope.object = new TransportType();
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
                    $scope.loading.submit = false;
                    $scope.$apply();
                }
            });
        }
    })
</script>
@include('partials.confirm')
@endsection
