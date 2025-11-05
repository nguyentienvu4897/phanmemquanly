@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý cấp dịch vụ bảo dưỡng
@endsection

@section('content')
    <div ng-controller="levels" ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="button-tool pb-3 text-right">
                            <a href="javascript:void(0)" class="btn btn-info" data-target="#createModal" data-toggle="modal">
                                <i class="fa fa-plus"></i> Thêm mới</a>
                        </div>
                        <table id="table-list">

                        </table>
                    </div>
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
                                <h4 class="semi-bold">Cấp dịch vụ bảo dưỡng</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="form-label">Tên cấp</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text" name="name"
                                        ng-model="editing.name" ng-class="{'is-invalid': errors && errors.name}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </form>
            </div>

            <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form method="POST" role="form" id="createForm">
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="semi-bold">Cấp dịch vụ bảo dưỡng</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="form-label">Tên cấp</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong><% errors.name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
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
        var table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('level.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'name', title: "Tên cấp"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'name', search_type: "text", placeholder: "Tên cấp"},
		]
	}).datatable;
    app.controller('levels', function ($scope, $http) {

        $scope.editing = {};
        $scope.types = COST_TYPES;

        $('#table-list').on( 'click', '.edit', function () {
            $scope.editing = table.row( $(this).parents('tr') ).data();

            $scope.errors = null;
            $scope.$apply();
            $('#editModal').modal('show');
        });

        $('#editForm').submit(function(e) {
            e.preventDefault();
            var url = "/admin/sale/levels/" + $scope.editing.id;
            var data =  $scope.editing;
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
                        table.draw();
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
            var url = "{!! route('level.store') !!}";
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
                        table.draw();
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
        });
    });
    </script>
    @include('partials.confirm')
@endsection
