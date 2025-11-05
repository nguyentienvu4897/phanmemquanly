@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
  Quản lý hồ sơ nhân viên
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('employeeInfos') }}
@endsection

@section('content')
<div class="row" ng-controller="EmployeeInfo">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-3 text-right">
					<a href="#" class="btn btn-info statistics-employee-button">Tổng hợp nhanh</a>
                    <input type="hidden" id="statistics-employee-input">
{{--					<a href="{{ route('employeeInfoCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>--}}
{{--					<a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>--}}
					<a href="{{ route('employeeInfo.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
					<a href="{{ route('employeeInfo.exportExcel') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
					<a href="{{ route('employeeInfo.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
				</div>
				<table id="table-list">
				</table>
			</div>
		</div>
	</div>

    <div class="modal fade" id="modalExport" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xuất excel</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Chọn công ty</label>
                        <select ng-model="company_id" class="form-control" id="select2-department-1">
                            <option value="all">Tất cả</option>
                            @foreach($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chọn phòng ban</label>
                        <select ng-model="department_id" class="form-control" id="select2-department-1">
                            <option value="all">Tất cả</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Trạng thái</label>
                        <select ng-model="status" class="form-control" id="select2-department-1">
                            <option value="all">Tất cả</option>
                            <option value="0">Khoá</option>
                            <option value="1">Hoạt động</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Chọn mục xuất</label>
                        <div class="checkbox" id="checkboxes">
                            <div ng-repeat="c in columnOptions">
                                <input type="checkbox" name="column-export" id="c.column"
                                       ng-click="chooseColumnExport($event)"
                                       data-url="" value="<%c.column%>"/>
                                <label for="name"><%c.name%></label>
                            </div>
                        </div>

                    </div>

                    <div class="form-group" >
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                            <i class="fa fa-print"></i> Xuất
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="modalStatisticsEmployee" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="width: 500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold"><%department_name%></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p>Tổng nhân viên: <%total_employee%></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p>Nhân viên nam: <%total_employee_male%></p>
                            <p>Nhân viên nữ: <%total_employee_female%></p>
                        </div>
                        <div class="col-md-6">
                            <p>Nhân viên đang hoạt động: <%total_employee_active%></p>
                            <p>Nhân viên đã nghỉ: <%total_employee_deactivate%></p>
                        </div>

                    </div>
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
	var datatable = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('employeeInfo.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'fullname', orderable: false, title: "Tên"},
			{data: 'email', orderable: false, title: "Email"},
			{data: 'department_id', orderable: false, title: "Phòng ban"},
			{data: 'telephone', title: "SĐT"},
			{data: 'address', title: "Địa chỉ"},
			{data: 'status', title: "Trạng thái"},
			{data: 'updated_by', orderable: false, title: "Người sửa gần nhất"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'fullname', search_type: "text", placeholder: "Tên"},
			{data: 'email', search_type: "text", placeholder: "Email"},
			{data: 'telephone', search_type: "text", placeholder: "SĐT"},
			{data: 'address', search_type: "text", placeholder: "Địa chỉ"},
            {
                data: 'company', search_type: "select", placeholder: "Công ty",
                column_data: @json($companies),
            },
			{
				data: 'department', search_type: "select", placeholder: "Phòng ban",
				column_data: @json($departments),
			},
			{
				data: 'status', search_type: "select", placeholder: "Trạng thái",
				column_data: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}],
			},
		],
	}).datatable;

	app.controller('ImportExcel', function ($scope) {
		$scope.sample = "{{ asset('samples/ImportExcel_NhanVien.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('employeeInfo.importExcel') !!}";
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
                        datatable.draw();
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

    app.controller('EmployeeInfo', function ($scope) {
        $scope.column_exports = [];
        $scope.columnOptions = [
            {"name":"Tên", "column":"fullname"},
            {"name":"Phòng ban", "column":"department_id"},
            {"name":"Email", "column":"email"},
            {"name":"SĐT", "column":"telephone"},
            {"name":"Địa chỉ", "column":"address"},
            {"name":"Trạng thái", "column":"status"},
        ];

        $('#select2-department-1').select2({
            dropdownParent: $('#modalExport'),
        });

        $(document).on('click', '.export-button', function (event) {
            event.preventDefault();
            $scope.$applyAsync();

            $("input[name='column-export']").prop('checked', false);
            $scope.column_exports = [];

            $('#modalExport').modal('show');
        });

        $scope.chooseColumnExport = function(e) {
            if (e.target.checked) $scope.column_exports.push(e.target.value)
            else $scope.column_exports = $scope.column_exports.filter(val => val != e.target.value);
            console.log($scope.column_exports);
        }

        $scope.handleExport = function () {
            if ($scope.column_exports.length > 0) {
                let url = "{{route('employeeInfo.exportExcel')}}";
                let params = {
                    department_id: $scope.department_id,
                    company_id: $scope.company_id,
                    status: $scope.status,
                    'columns[]': $scope.column_exports
                }
                window.location.href = `${url}${$scope.buildQueryString(params)}`;
            }
        }

        $scope.buildQueryString = function (params) {
            const queryString = Object.keys(params).filter(key => params[key] && (!(params[key] instanceof Array) || params[key].length > 0)).map(key => {
                if (!(params[key] instanceof Array)) return `${key}=${encodeURIComponent(params[key])}`
                return params[key].filter(v => v).map(v => `${key}=${encodeURIComponent(v)}`).join('&')
            }).join('&')
            return queryString ? `?${queryString}` : ''
        }

        $(document).on('click', '.statistics-employee-button', function (event) {
            let department_id = $("#statistics-employee-input").val();
            let url = "{{route('employeeInfo.statistics', ['departmentId' => 'departmentId'])}}";
            url = url.replace('departmentId', department_id);
            if(!department_id) {
                toastr.warning('Chưa chọn phòng ban');
                return;
            }
            $.ajax({
                url: url,
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    'department_id': department_id,
                },
                success: function (response) {
                    $scope.department_name = response.department_name;
                    $scope.total_employee = response.total;
                    $scope.total_employee_male = response.total_male;
                    $scope.total_employee_female = response.total_female;
                    $scope.total_employee_active = response.total_active;
                    $scope.total_employee_deactivate = response.total_deactivate;
                    $('#modalStatisticsEmployee').modal('show');
                },
                error: function () {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        })

    });

</script>
@include('partials.confirm')
@endsection
