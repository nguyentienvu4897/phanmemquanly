@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh mục lái xe
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('drives') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Drives">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createDrive" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="drive_list">
                        <thead>
                            <tr>
                                <th>Tên lái xe</th>
                                <th>SĐT</th>
                                <th>Năm sinh</th>
                                <th>CMND</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th class="text-search"></th>
                                <th class="text-search"></th>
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
        <div class="modal fade" id="editDrive" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editDriveForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa thông tin lái xe</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên lái xe</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name" ng-model="editingDrive.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="phone" ng-model="editingDrive.phone" ng-class="{'is-invalid': errors && errors.phone}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.phone">
                                    <strong>
                                        <% errors.phone[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Năm sinh</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="birth_year" ng-model="editingDrive.birth_year" ng-class="{'is-invalid': errors && errors.birth_year}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.birth_year">
                                    <strong>
                                        <% errors.birth_year[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Số bằng lái xe</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="driver_license" ng-model="editingDrive.driver_license" ng-class="{'is-invalid': errors && errors.driver_license}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.driver_license">
                                    <strong>
                                        <% errors.driver_license[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">CMND</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="id_card" ng-model="editingDrive.id_card" ng-class="{'is-invalid': errors && errors.id_card}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.id_card">
                                    <strong>
                                        <% errors.id_card[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="submit()"><i class="fa fa-save"></i> Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                                </button>
                            </div>

                        </div>
                        <!-- /.modal-content -->
                    </div>
                </div>
            </form>
        </div>
    </div>
    @include('partials.sale.createDrive')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    column_data = {
        }
        $('#drive_list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control" type="text" />');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
			else $(this).html('');
		});
        var tableElement = $('#drive_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('drives.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'name'},
                {data: 'phone'},
                {data: 'birth_year'},
                {data: 'id_card'},
                {data: 'action', orderable: false}
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#drive_list .search-column th:eq(${this.index()}) select`);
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
					$(`#drive_list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
						if (column.search() !== this.value) {
							column
								.search(this.value)
								.draw();
						}
					});
				});
			}
        });
        app.controller('Drives', function ($scope, $http) {
            $scope.editingDrive = {};
            $('#drive_list').on('click', '.edit', function () {
                $scope.editingDrive = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editDrive').modal('show');
            });

            $scope.submit = function () {
                var url = "/admin/drives/" + $scope.editingDrive.id;
                var data = $('#editDriveForm').serialize();
                $scope.loading = true;
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editDrive').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                });
            }
        })
</script>
@include('partials.confirm')
@endsection