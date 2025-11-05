@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý nhóm khách hàng
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('customer_groups') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="CustomerGroups">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createCustomerGroup" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                        <a href="{{ route('customers.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                        <a href="{{ route('customers.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                        <a href="{{ route('customers.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                    </div>
                    <table class="table table-hover table-condensed table-bordered table-head-border" id="customer_group_list">
                        <thead>
                            <tr>
                                <th>Tên nhóm</th>
                                <th>Người sửa (gần nhất)</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th class="text-search"></th>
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
        <div class="modal fade" id="editCustomerGroup" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editGroupForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa nhóm</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên nhóm</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="name" ng-model="editingCustomerGroup.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingCustomerGroup.status" ng-class="{'is-invalid': errors && errors.status}">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Khóa</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                    <strong>
                                        <% errors.status[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="no_require_vat" name="no_require_vat" ng-model="editingCustomerGroup.no_require_vat">
                                    <label class="border-checkbox-label m-0" for="no_require_vat">Khách không bắt buộc VAT</label>
                                </div>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>
                    </div>
                </div>
        </div>
        </form>
    </div>
</div>
@include('partials.sale.createCustomerGroup')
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
        $('#customer_group_list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control" type="text" />');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
			else $(this).html('');
		});
        var tableElement = $('#customer_group_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('customerGroups.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'name'},
                {data: 'updated_by', orderable: false},
                {data: 'status',
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
			    },
                {data: 'action', orderable: false},
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#customer_group_list .search-column th:eq(${this.index()}) select`);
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
					$(`#customer_group_list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
						if (column.search() !== this.value) {
							column
								.search(this.value)
								.draw();
						}
					});
				});
			}
        });
        app.controller('CustomerGroups', function ($scope, $http) {
            $scope.editingCustomerGroup = {};
            $scope.nations = @json(App\Model\Common\Nation::where('status',1)->get());
            $('#customer_group_list').on('click', '.edit', function () {
                $scope.editingCustomerGroup = table.row($(this).parents('tr')).data();
				$scope.editingCustomerGroup.no_require_vat = !!Number($scope.editingCustomerGroup.no_require_vat);
                $scope.errors = null;
                $scope.$apply();
                $('#editCustomerGroup').modal('show');
            });

            $('#editGroupForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/customer_groups/" + $scope.editingCustomerGroup.id;
                var data = $('#editGroupForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editCustomerGroup').modal('hide');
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