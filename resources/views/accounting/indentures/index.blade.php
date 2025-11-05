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
Danh sách khế ước
@endsection
@section('content')
<div class="row" ng-controller="Indenture" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" class="btn btn-info" ng-click="onAdd()">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table id="table-list">

                </table>
            </div>
        </div>
    </div>


    <div class="modal fade" id="form-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form">
            @csrf
            <div class="modal-dialog modal-lg">
                <div class="modal-content-full">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            <% editing.id ? 'Chỉnh sửa khế ước' : 'Thêm mới khế ước' %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Mã khế ước</label>
                            <input class="form-control" ng-model="editing.code" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                <strong>
                                    <% errors.code[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên khế ước</label>
                            <input class="form-control" ng-model="editing.name" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày vay</label>
                            <input class="form-control date" ng-model="editing.loan_date" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.loan_date">
                                <strong>
                                    <% errors.loan_date[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số ngày vay</label>
                            <input class="form-control" ng-model="editing.number_loan_date" type="number">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.number_loan_date">
                                <strong>
                                    <% errors.number_loan_date[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày đáo hạn</label>
                            <input class="form-control date" ng-model="editing.due_date" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.due_date">
                                <strong>
                                    <% errors.due_date[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tài khoản vay</label>
                            <input class="form-control" ng-model="editing.loan_account" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.loan_account">
                                <strong>
                                    <% errors.loan_account[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Mã khách hàng cho vay</label>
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
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số khế ước</label>
                            <input class="form-control" ng-model="editing.number_identify" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.number_identify">
                                <strong>
                                    <% errors.number_identify[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lãi suất tháng</label>
                            <input class="form-control" ng-model="editing.monthly_interest_rate" type="number" step="0.1">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.monthly_interest_rate">
                                <strong>
                                    <% errors.monthly_interest_rate[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lãi suất năm</label>
                            <input class="form-control" ng-model="editing.annual_interest_rate" type="number" step="0.1">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.annual_interest_rate">
                                <strong>
                                    <% errors.annual_interest_rate[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Trạng thái</label>
                            <select class="form-control" ng-model="editing.status">
                                <option value="">Chọn trạng thái</option>
                                <option value="1" ng-selected="editing.status == 1">Hoạt động</option>
                                <option value="0" ng-selected="editing.status.length > 0 && editing.status == 0">Khóa</option>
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
			url: '{!! route('indenture.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code',orderable: false, title: "Mã khế ước"},
			{data: 'name',orderable: false, title: "Tên khế ước"},
			{data: 'loan_date',orderable: false, title: "Ngày vay"},
			{data: 'number_loan_date',orderable: false, title: "Số ngày vay"},
			{data: 'due_date', title: "Ngày đáo hạn"},
			{data: 'loan_account', title: "Tài khoản vay"},
			{data: 'customer_code',orderable: false, title: "Mã khách hàng"},
			{data: 'number_identify',orderable: false, title: "Số khế ước"},
			{data: 'monthly_interest_rate',orderable: false, title: "Lãi suất tháng"},
			{data: 'annual_interest_rate',orderable: false, title: "Lãi suất năm"},
			{data: 'status_text',orderable: false, title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã khế ước"},
			{data: 'name', search_type: "text", placeholder: "Tên khế ước"},
		],
	}).datatable;

    app.controller('Indenture', function ($scope, $http) {
        $scope.customers = [];
        $scope.editing = {
            code: '',
            name: '',
            loan_date: '',
            number_loan_date: '',
            due_date: '',
            loan_account: '',
            customer_id: '',
            number_identify: '',
            monthly_interest_rate: '',
            annual_interest_rate: '',
            status: 1
        };

        $scope.clearData = () => {
            for(const item in $scope.editing) {
                $scope.editing[item] = '';
            }
            $scope.errors = null;
            $('.select2-customers-in-modal').trigger('change');
            $('.select2').trigger('change');
        }

        $scope.onAdd = () => {
            $scope.clearData();
            $('#form-modal').modal('show');
        }

        $scope.mappingData = (data, dataNew) => {
            for(let key in data) {
                data[key] = dataNew[key]
            }
            return data;
        }

        $('#table-list').on( 'click', '.edit', function () {
            $scope.clearData();
            let dataEdit = table.row( $(this).parents('tr') ).data();
            $scope.editing = {
                ...$scope.mappingData($scope.editing, dataEdit),
                id: dataEdit.id,
            };
            $scope.customers = @json(\App\Model\Sale\Customer::getForSelect()).filter(val => val.id == dataEdit.customer_id);
            $scope.$apply();
            $('#form-modal').modal('show');
        });

        $('#form').submit(function(e) {
            e.preventDefault();

            let url = $scope.editing.id ? "/admin/accounting/indentures/" + $scope.editing.id : "{!! route('indenture.store') !!}";
            let method = $scope.editing.id ? 'put' : 'post';

            $scope.loading = true;
            $scope.$apply();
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
