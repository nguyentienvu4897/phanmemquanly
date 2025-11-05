@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
	.customer-group {
		padding: 2px;
		background: #eee;
		border-radius: .25rem;
		margin: 2px;
	}
</style>
@endsection

@section('title')
	Danh sách khách hàng
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('customers') }}
@endsection

@section('content')
<div class="row" ng-controller="CustomerController">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-3 text-right">
					<a href="{{ route('customerCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
					<a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
					<a href="{{ route('customers.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
					<a href="{{ route('customers.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
					<a href="{{ route('customers.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
					<a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="fa fa-columns"></i> Tùy chỉnh cột</a>
					{{-- <a href="javascript:void(0)" class="btn btn-inverse" ng-click="clearColumnSettings()"><i class="fa fa-trash"></i> Xóa cấu hình</a> --}}
				</div>
				<table id="table-list">
                    <thead>
                        <tr id="header">
                        </tr>
                    </thead>
				</table>
			</div>
		</div>
	</div>
    <div class="modal fade" id="columnSetting" tabindex="-1" role="dialog"
		aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">Điều chỉnh cột hiển thị</h4>
				</div>
				<div class="modal-body">
					<button class="btn btn-default btn-sm btn-small" ng-click="resetDefault()" style="margin-bottom: 10px"><i class="icon-reload"></i>   Phục hồi mặc định</button>
					<div ui-sortable="sortableOptions" ng-model="tempSetting">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in tempSetting track by $index">
							<div class="border-checkbox-section" style="flex-grow: 1">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.header %></label>
								</div>
							</div>
                            <div class="box-icon drag-handle">
								<i class="fa fa-bars" aria-hidden="true"></i>
                            </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-info" data-dismiss="modal" ng-click="applyColumnSetting()"><i class="fa fa-save"></i>   Áp dụng</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Hủy</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
</div>

@include('partials.modals.importExcel')

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    var table;

    var initTable = function (columns = []) {
        if (table) table.clear().destroy();
        // Lọc các cột chỉ bao gồm những cột được đánh dấu là hiển thị
        columns = columns.filter(function(column) {
            return column.visible;
        });

        // Sắp xếp lại các cột theo thứ tự trong mảng columns
        var orderedColumns = columns.map(function(col) {
            return {
                ...col,
                title: col.header,
            };
        });

        $("#header").empty();
		orderedColumns.forEach(function(column) {
			$("#header").append("<th>" + column.title + "</th>");
		})

        table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('customers.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: orderedColumns,
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã khách"},
                {data: 'tax_code', search_type: "text", placeholder: "MST/SĐT"},
                {data: 'name', search_type: "text", placeholder: "Tên khách"},
                {data: 'identity_card_number', search_type: "text", placeholder: "Số CCCD"},
                {data: 'gara_name', search_type: "text", placeholder: "Tên đơn vị"},
                {
                    data: 'type', search_type: "select", placeholder: "Đối tượng",
                    column_data: [{id: 1, name: "Cá nhân"}, {id: 2, name: "Tổ chức"}],
                },
                {
                    data: 'group', search_type: "select", placeholder: "Nhóm khách",
                    column_data: @json($groups),
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}],
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người sửa (gần nhất)",
                    column_data: EMPLOYEES
                },
                {
                    data: 'is_manufacturer', search_type: "select", placeholder: "Khách hàng hãng",
                    column_data: [{id: 0, name: "Không"}, {id: 1, name: "Có"}],
                },
                {
                    data: 'vehicle_manufact_id', search_type: "select", placeholder: "Hãng xe",
                    column_data: @json(App\Model\Common\VehicleManufact::getForSelect()),
                },
                {
                    data: 'level_agent', search_type: "select", placeholder: "Cấp đại lý",
                    column_data: [{id: 1, name: "Cấp 1"}, {id: 2, name: "Cấp 2"}, {id: 3, name: "Cấp 3"}],
                },
            ],
            search_by_info: true,
            search_members_of_department: true,
            search_by_nationality: true,
            search_only_province: true
        }).datatable;

        table.draw();
    }

	app.controller('CustomerController', function ($scope) {
        $scope.defaultColumns = [
            { data: 'DT_RowIndex', visible: true, orderable: false, header: "STT" },
            { data: 'code', visible: true, header: "Mã khách" },
            { data: 'tax_code', visible: true, header: "MST/SĐT" },
            { data: 'fullname', visible: true, header: "Tên khách" },
            { data: 'customer_type', visible: true, header: "Đối tượng" },
            { data: 'customer_groups', visible: true, orderable: false, header: "Nhóm khách" },
            { data: 'address', visible: true, orderable: false, header: "Địa chỉ" },
            { data: 'province', visible: true, orderable: false, header: "Tỉnh/TP" },
            { data: 'status', visible: true, header: "Trạng thái" },
            { data: 'gara_name', visible: false, header: "Tên đơn vị" },
            { data: 'short_name', visible: false, header: "Tên viết tắt" },
            { data: 'invoice_export_address', visible: false, header: "Địa chỉ xuất hóa đơn" },
            { data: 'parent_company', visible: false, header: "Công ty mẹ" },
            { data: 'vehicle_manufact', visible: false, header: "Hãng xe" },
            { data: 'level_agent', visible: false, header: "Cấp đại lý" },
            { data: 'created_by', visible: false, header: "Người tạo" },
            { data: 'updated_by', visible: false, header: "Người sửa (gần nhất)" },
            { data: 'action', visible: true, orderable: false, header: "Hành động" }
        ];

        $scope.displayColumns = clone($scope.defaultColumns);

        let savedSetting = localStorage.getItem('customer-columns');

        if (savedSetting) $scope.displayColumns = JSON.parse(savedSetting);

        $scope.sortableOptions = {
            handle: '> .drag-handle',
        };

        $scope.columnSetting = function () {
            $scope.tempSetting = clone($scope.displayColumns);
            $("#columnSetting").modal("show");
        };

        $scope.resetDefault = function() {
            $scope.tempSetting = clone($scope.defaultColumns);
        }

        $scope.applyColumnSetting = function () {
            $scope.displayColumns = clone($scope.tempSetting);
            initTable($scope.displayColumns)
            localStorage.setItem('customer-columns', JSON.stringify($scope.displayColumns));
        }

        // clear storage 'customer-columns'
        // $scope.clearColumnSettings = function () {
        //     localStorage.removeItem('customer-columns');
        //     $scope.displayColumns = clone($scope.defaultColumns);
        //     initTable($scope.displayColumns);
        // }

        initTable($scope.displayColumns)
	});

	app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_KhachHang.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('customers.importExcel') !!}";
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
                        table.draw();
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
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
