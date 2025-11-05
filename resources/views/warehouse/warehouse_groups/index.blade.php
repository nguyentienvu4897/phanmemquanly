@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection
@section('title')
Quản lý nhóm kho
@endsection

@section('content')
<div class="row" ng-controller="Warehouse" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createModal" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên nhóm</th>
                            <th>Người sửa (gần nhất)</th>
                            <th>Ngày sửa (gần nhất)</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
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
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editModalForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa Nhóm kho</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên nhóm</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="editingObject.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <span class="text-danger">(*)</span>
                            <select name="company_id" class="select2-in-modal form-control" ng-model="editingObject.company_id">
                                @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                    <option value="{{ $c->id }}" ng-selected="{{$c->id}} == editingObject.company_id">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_id">
                                <strong>
                                    <% errors.company_id[0] %>
                                </strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="is_default" name="is_default" ng-model="editingObject.is_default" ng-checked="editingObject.is_default">
                                    <label class="border-checkbox-label m-0" for="is_default">Nhóm mặc định</label>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-disabled="loading" ng-click="edit()"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
    </div>
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createModalForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới nhóm kho</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên nhóm</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <span class="text-danger">(*)</span>
                            <select name="company_id" class="select2-in-modal form-control">
                                <option value="">Chọn công ty</option>
                                @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_id">
                                <strong>
                                    <% errors.company_id[0] %>
                                </strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="is_order" name="is_default">
                                    <label class="border-checkbox-label m-0" for="is_order">Nhóm mặc định</label>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-disabled="loading" ng-click="create()"><i class="fa fa-save"></i> Lưu</button>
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
    column_data = {
        }
        $('#table-list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
                $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
            else if ($(this).hasClass("select-search"))
                $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
		});
        var tableElement = $('#table-list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('warehouseGroup.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'created_by', orderable: false},
                {data: 'created_at'},
                {data: 'action', orderable: false},
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#table-list .search-column th:eq(${this.index()}) select`);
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
					$(`#table-list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
						if (column.search() !== this.value) {
							column
								.search(this.value)
								.draw();
						}
					});
				});
			}
        });
        app.controller('Warehouse', function ($scope, $http) {
            $scope.editingObject = {};

            $('#table-list').on('click', '.edit', function () {
                $scope.editingObject = table.row($(this).parents('tr')).data();
                console.log($scope.editingObject)
                $scope.errors = null;
                $scope.$apply();
                $('#editModal').modal('show');
            });

            $scope.edit = function() {
                var url = "/admin/warehouse/warehouse_groups/" + $scope.editingObject.id;
                var data = $('#editModalForm').serialize();
                $scope.loading = true;
                $scope.$applyAsync();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$applyAsync();
                });
            }

            $scope.create = function() {
                var url = "{!! route('warehouseGroup.store') !!}";
                var data = $('#createModalForm').serialize();
                $scope.loading = true;
                $scope.$applyAsync();
                $.post(url, data, function(response) {
                    if (response.success) {
                        $('#createModal').modal('hide');
                        document.getElementById("createModalForm").reset();
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$applyAsync();
                });
            }
        })
</script>
@include('partials.confirm')
@endsection
