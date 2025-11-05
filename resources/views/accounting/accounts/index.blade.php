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
Danh mục tài khoản
@endsection
@section('content')
<div class="row" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    {{-- <a data-toggle="modal" href="javascript:void(0)" --}} {{-- class="btn btn-info" ng-click="onAdd()">--}}
                        {{-- <i class="fa fa-plus"></i> Thêm mới--}}
                        {{-- </a>--}}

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
                            <label class="form-label">Loại công nợ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="editing.account_id">
                                <option value="">Chọn loại công nợ</option>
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
    @include('partials.modals.importExcel')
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
			url: '{!! route('account.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'level_1', orderable: false, title: "Cấp 1"},
			{data: 'level_2',orderable: false, title: "Cấp 2"},
			{data: 'level_3',orderable: false, title: "Cấp 3"},
            {data: 'name', orderable: false, title: "Tên tài khoản"},
            {data: 'type', orderable: false, title: "Loại tài khoản"},
            {data: 'is_account_follow_dept', orderable: false, title: "Tài khoản theo dõi công nợ"},
            {data: 'created_by', orderable: false, title: "Người tạo"},
            {data: 'updated_by', orderable: false, title: "Người cập nhật"},
            {data: 'created_at', orderable: false, title: "Ngày tạo"},
            {data: 'updated_at', orderable: false, title: "Ngày cập nhật"},
            {data: 'status', orderable: false, title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'identify_number', search_type: "text", placeholder: "Số tài khoản"},
			{data: 'name', search_type: "text", placeholder: "Tên tài khoản"},
			{
                data: 'level', search_type: "select", placeholder: "Cấp",
                column_data: [
                    {id: 1, name: 'Cấp 1'},
                    {id: 2, name: 'Cấp 2'},
                    {id: 3, name: 'Cấp 3'}
                ]
            },
            {
                data: 'type', search_type: "select", placeholder: "Loại tài khoản",
                column_data: @json(\App\Model\Accounting\Account::getTypeForSelect())
            },
            {
                data: 'is_account_follow_dept', search_type: "select", placeholder: "Tài khoản theo dõi công nợ",
                column_data: [
                    {id: 1, name: 'Có'},
                    {id: 0, name: 'Không'},
                ]
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
		],
        create_link: "{{ route('account.create') }}",
        import_link_with_params: true,
        print_link: "{!! route('print.list_account_root') !!}",
        export_link: "{!! route('export.list_account_root') !!}",
	}).datatable;


    $(document).on('click', '.export-button', function(event) {
        event.preventDefault();
        let data = {};
        mergeSearchV2(data);
        window.location.href = $(this).attr('href') + "?" + $.param(data);
    })

    app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_TaiKhoan.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('importExcel.list_account_root') !!}";
            var data = new FormData(document.getElementById('import-excel-form'));
            $scope.loading = true;
            $scope.errors = null;
            $scope.import_details = null;
            $.ajax({
                type: 'POST',
                url: url,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $scope.import_details = response.details;
                        table.ajax.reload();
                        $scope.loading = false;
                        // $('#import-excel').modal('hide');
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                        $scope.loading = false;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $('#import-excel').on('hidden.bs.modal', function (e) {
            document.getElementById('import-excel-form').reset();
            $scope.errors = null;
            $scope.import_details = null;
            $scope.$applyAsync();
        })
    });
</script>
@include('partials.confirm')
@endsection
