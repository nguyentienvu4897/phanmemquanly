@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý Đơn vị hàng hóa
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('Units') }}
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('pi-units.unitCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                    <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
                    <a href="{{ route('pi-units.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('pi-units.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('pi-units.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="unit_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th>Đơn vị cơ bản</th>
                            <th>Trạng thái</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="can_be_base"></th>
                            <th class="select-search" data-column="status"></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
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
    column_data = {
            can_be_base: [{id: 1, name: "Có"}, {id: 0, name: "Không"}],
            status: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}],
        }
        $('#unit_list .search-column th').each(function () {
            if ($(this).hasClass("text-search"))
                $(this).html('<input class="form-control" type="text" />');
            else if ($(this).hasClass("select-search"))
                $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
            else $(this).html('');
        });
        var tableElement = $('#unit_list');
        var datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: '{!! route('pi-units.searchData') !!}',
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'name'},
                {data: 'can_be_base'},
                {
                    data: 'status',
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
                },
                {
                    data: 'updated_at',
                    render: function (data) {
                        return data;
                    }
                },
                {
                    data: 'created_by', orderable: false,
                    render: function (data) {
                        return data;
                    }
                },
                {
                    data: 'action', orderable: false
                }
            ],
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#unit_list .search-column th:eq(${this.index()}) select`);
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
					$(`#unit_list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
						if (column.search() !== this.value) {
							column
								.search(this.value)
								.draw();
						}
					});
				});
			}
        });

        app.controller('ImportExcel', function ($scope) {
            $scope.sample = "{{ asset('samples/ImportExcel_DonVi.xlsx') }}";
            $scope.import = function() {
                var url = "{!! route('pi-units.importExcel') !!}";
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
