@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh mục cảng đi - cảng đến
@endsection
@section('content')
<div class="row" ng-controller="Order" ng-cloak>
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<table id="table-list">

				</table>
			</div>
		</div>
	</div>

    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="editForm">
        @method('PUT')
        @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name"
                                ng-model="editing.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <div class="border-checkbox-section my-auto mr-3" title="Là cảng đến">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="is_end_port" name="is_end_port" ng-model="editing.is_end_port">
                                    <label class="border-checkbox-label m-0" for="is_end_port">Là cảng đến</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" ng-if="editing.is_end_port">
                            <label class="form-label">Nhóm cảng đến</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" name="group_end_port">
                                <option ng-repeat="g in group_end_ports" ng-value="g.id" ng-selected="g.id == editing.group_end_port">
                                    <% g.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.group_end_port[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading">
							<i class="fa fa-save" ng-if="!loading"></i>
							<i class="fa fa-spinner fa-spin" ng-if="loading"></i>
							Lưu
						</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
	</div>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog"
		aria-hidden="true">
        <form method="POST" role="form" id="createForm">
        @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <div class="border-checkbox-section my-auto mr-3" title="Là cảng đến">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="is_end_port" name="is_end_port" ng-model="editing.is_end_port">
                                    <label class="border-checkbox-label m-0" for="is_end_port">Là cảng đến</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" ng-if="editing.is_end_port">
                            <label class="form-label">Nhóm cảng đến</label>
                            <span class="text-danger">(*)</span>
                           <select class="form-control" name="group_end_port">
                                <option ng-repeat="g in group_end_ports" ng-value="g.id">
                                    <% g.name %>
                                </option>
                           </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.group_end_port[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading">
							<i class="fa fa-save" ng-if="!loading"></i>
							<i class="fa fa-spinner fa-spin" ng-if="loading"></i>
							Lưu
						</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>Hủy</button>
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
    let datatable = new DATATABLE('table-list', {
        ajax: {
            url: '{!! route('Port.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'name', title: "Tên"},
            {data: 'is_end_port_html', orderable: false, title: "Là cảng đến"},
            {data: 'group_end_port_name', orderable: false,  title: "Nhóm cảng đến"},
			{data: 'status', title: "Trạng thái"},
            {data: 'updated_by', title: "Người sửa gần nhất"},
			{data: 'updated_at', title: "Ngày sửa gần nhất"},
            {data: 'action', orderable: false, title: "Hành động"}
        ],
        search_columns: [
			{data: 'name', search_type: 'text', placeholder: "Tên"},
			{
				data: 'status', search_type: 'select', placeholder: "Trạng thái",
				column_data: @json(App\Model\Order\ShippingCondition::STATUSES)
			},
			{
				data: 'updated_by', search_type: 'select', placeholder: "Người sửa gần nhất",
				column_data: EMPLOYEES
			}
		],
		create_modal: "createModal"
    }).datatable;

    app.controller('Order', function ($scope, $http) {
        $scope.editing = {};
        $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
        $('#table-list').on( 'click', '.edit', function () {
            $('#editModal').modal('show');
            $scope.editing = {...datatable.row( $(this).parents('tr') ).data()}
            $scope.errors = null;
            $scope.$applyAsync();
        });

        $('#editForm').submit(function(e) {
            e.preventDefault();
            var url = "/admin/orders/ports/" + $scope.editing.id;
            var data = $('#editForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                url: url,
                type: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        document.getElementById("editForm").reset();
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
                    $scope.$applyAsync();
                }
            });
        })

        $('#createForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('Port.store') !!}";
            var data = $('#createForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        $('#createModal').modal('hide');
                        document.getElementById("createForm").reset();
                        datatable.ajax.reload();
                        toastr.success(response.message);
                        $scope.errors = null;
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
                    $scope.editing.is_end_port = false;
                    $scope.$applyAsync();
                }
            });
        })
    })
</script>
@include('partials.confirm')
@endsection
