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
Chi tiết công nợ khách hàng
@endsection
@section('content')
<div class="row" ng-controller="Dept" ng-cloak>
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
                            <% editing.id ? 'Chỉnh công nợ' : 'Thêm mới công nợ' %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-customers-in-modal" ng-model="editing.customer_id">
                                <option value="">Chọn khách hàng</option>
                                <option ng-repeat="t in customers track by $index" ng-value="t.id" ng-selected="t.id === editing.customer_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.customer_id">
                                <strong>
                                    <% errors.customer_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">Loại dư nợ</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-model="editing.type">
                                        <option value="">Chọn loại dư nợ</option>
                                        <option value="1" ng-selected="editing.type == 1">Dư nợ</option>
                                        <option value="2" ng-selected="editing.type == 2">Dư có</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                                        <strong>
                                            <% errors.type[0] %>
                                        </strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">Giá trị</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text" ng-model="editing.dept_value" data-type="currency" ng-class="{'is-invalid': errors && errors.dept_value}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.dept_value">
                                        <strong>
                                            <% errors.dept_value[0] %>
                                        </strong>
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="form-label">Tài khoản nợ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="editing.account_id">
                                <option value="">Chọn tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == editing.account_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.account_id">
                                <strong>
                                    <% errors.account_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mã khế ước</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="editing.indenture_id">
                                <option value="">Chọn loại công nợ</option>
                                <option ng-repeat="t in indentures track by $index" ng-value="t.id" ng-selected="t.id == editing.indenture_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.indenture_id">
                                <strong>
                                    <% errors.indenture_id[0] %>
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
    let ACCOUNTS = @json(\App\Model\Accounting\Account::getForSelect());
    let INDENTURES = @json(\App\Model\Accounting\Indenture::getForSelect());
    let PROVINCES = @json(\App\Model\Common\Province::getForSelect());
    let table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('customer-dept.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'contract_code', orderable: false, title: "Mã hợp đồng"},
            {data: 'deptable_id', orderable: false, title: "Mã phiếu"},
			{data: 'deptable_type', orderable: false, title: "Loại phiếu"},
			{data: 'currency_id', orderable: false, title: "Loại tiền"},
            {data: 'dept', title: "Dư nợ ngoại tệ"},
            {data: 'dept_have', title: 'Dư có ngoại tệ'},
			{data: 'exchange_rate', orderable: false, title: "Tỷ giá"},
			{data: 'account_name',orderable: false, title: "Tài khoản nợ"},
            {data: 'dept_exchange', title: "Dư nợ VNĐ"},
            {data: 'dept_have_exchange', title: 'Dư có VNĐ'},
            {data: 'account_ref_id', title: 'Tài khoản đối ứng'},
            {data: 'type', orderable: false, title: 'Kiểu nợ'},
			// {data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'account_id', search_type: "select", placeholder: "Tài khoản nợ",
                column_data: ACCOUNTS
            },
            {
                data: 'contract_code', search_type: "text", placeholder: "Mã hợp đồng",
            },
            {
                data: 'type', search_type: "select", placeholder: "Kiểu nợ",
                column_data: TYPE_DEPT_FOR_SELECT
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người lập",
                column_data: EMPLOYEES
            },
		],
        search_by_time: true
	}).datatable;

    app.controller('Dept', function ($scope, $http) {
        $scope.accounts = ACCOUNTS;
        $scope.indentures = INDENTURES;

        $scope.customers = [];
        $scope.editing = {
            customer_id: '',
            account_id: '',
            indenture_id: '',
            dept_value: '',
            type: ''
        };

        $scope.clearData = () => {
            for(const item in $scope.editing) {
                $scope.editing[item] = '';
            }
            $scope.errors = null;
            $('.select2-customers-in-modal').trigger('change');
            $('.select2').trigger('change');
        }

        $scope.mappingData = (data, dataNew) => {
            for(let key in data) {
                data[key] = dataNew[key]
            }
            return data;
        }

        $scope.onAdd = () => {
            $scope.clearData();
            $('#form-modal').modal('show');
        }

        $('#table-list').on( 'click', '.edit', function () {
            $scope.clearData();
            let dataEdit = table.row( $(this).parents('tr') ).data();
            $scope.editing = {
                ...$scope.mappingData($scope.editing, dataEdit),
                dept_value: $scope.editing.dept_value.toLocaleString('en'),
                id: dataEdit.id,
            };
            $('.select2-customers-in-modal').trigger('change');
            $('.select2').trigger('change');
            $scope.customers = @json(\App\Model\Sale\Customer::getForSelect()).filter(val => val.id == dataEdit.customer_id);
            $scope.$applyAsync();
            $('#form-modal').modal('show');
        });

        $('#form').submit(function(e) {
            e.preventDefault();

            let url = $scope.editing.id ? "/admin/accounting/customer-dept/" + $scope.editing.id : "{!! route('customer-dept.store') !!}";
            let method = $scope.editing.id ? 'put' : 'post';

            $scope.loading = true;
            $scope.$applyAsync();
            $.ajax({
                url: url,
                type: method,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {...$scope.editing, dept_value: parseNumberString($scope.editing.dept_value)},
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
