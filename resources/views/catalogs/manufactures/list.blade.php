@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý hãng sản xuất
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('manufac') }}
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('manufacCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                    <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
                    <a href="{{ route('manufactures.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('manufactures.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('manufactures.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table id="manufacture_list">
                </table>
            </div>
        </div>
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
    new DATATABLE('manufacture_list', {
            ajax: {
                url: '{!! route('manufactures.searchData') !!}',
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
                    data: 'deputy', orderable: false, title: "Kế hoạch mua hàng"
                },
                {
                    data: 'represent', orderable: false, title: "Đại diện hãng"
                },
                {
                    data: 'config', orderable: false, title: "Cấu hình"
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
                {
                    data: 'updated_by', search_type: "select", placeholder: "Người cập nhật",
                    column_data: EMPLOYEES
                },
                {
                    data: 'buyer_id', search_type: "select", placeholder: "Người mua hàng",
                    column_data: EMPLOYEES
                },
                {
                    data: 'deputy_id', search_type: "select", placeholder: "Kế hoạch mua hàng",
                    column_data: EMPLOYEES
                },
                {
                    data: 'represent_id', search_type: "select", placeholder: "Đại diện hãng",
                    column_data: EMPLOYEES
                },
            ]
        });

        app.controller('ImportExcel', function ($scope) {
            $scope.sample = "{{ asset('samples/ImportExcel_HangSX.xlsx') }}";
            $scope.import = function() {
                var url = "{!! route('manufactures.importExcel') !!}";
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
</script>
@include('partials.confirm')
@endsection
