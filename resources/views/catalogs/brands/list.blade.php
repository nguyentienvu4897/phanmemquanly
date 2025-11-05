@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý thương hiệu
@endsection

@section('breadcrumb')
{{ Breadcrumbs::render('brands') }}
@endsection
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('brandCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                    <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
                    <a href="{{ route('brands.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('brands.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('brands.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table id="table-list">
                </table>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.importExcel')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script !src="">
    var table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('brands.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'name', title: "Tên"},
                {data: 'code', title: "Mã"},
                {
                    data: 'status', title: "Trạng thái",
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
                },
                {
                    data: 'updated_at', title: "Ngày cập nhật"
                },
                {
                    data: 'updated_by', title: "Người cập nhật"
                },
                {
                    data: 'action', orderable: false, title: "Hành động"
                }
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên"},
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]
                },
                // {
                //     data: 'updated_by', search_type: "select", placeholder: "Người cập nhật",
                //     column_data: EMPLOYEES
                // },
                {data: 'updated_by', search_type: "select-ajax", placeholder: "Người cập nhật", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ]
        });

        app.controller('ImportExcel', function ($scope) {
            $scope.sample = "{{ asset('samples/ImportExcel_ThuongHieu.xlsx') }}";
            $scope.import = function() {
                var url = "{!! route('brands.importExcel') !!}";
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
                            table.datatable.draw();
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
