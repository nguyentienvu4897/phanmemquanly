@extends('layouts.app')

@section('title')
Quản lý thuộc tính
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .group {
        padding: 2px;
        background: #eee;
        border-radius: .25rem;
        margin: 2px;
    }

    #attribute-list_filter {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('attributeCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm
                        mới</a>
                    <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import
                        Excel</a>
                    <a href="{{ route('attributes.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('attributes.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('attributes.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="attribute-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên thuộc tính</th>
                            <!-- <th>Nhóm hàng hóa</th> -->
                            <th>Trạng thái</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
                            <!-- <th class="select-search" data-column="groups"></th> -->
                            <th class="select-search" data-column="status"></th>
                            <th></th>
                            <th></th>
                            <th>
                                <div style="width: 75px">
                                    <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
                            </th>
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
<script>
    column_data = {
        status: [{ id: 1, name: "Hoạt động" }, { id: 0, name: "Khóa" }],
        groups: @json(\ App\Model\Product\Group::select(['id', 'name'])->get())
    }
    $('#attribute-list .search-column th').each(function () {
        if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });
    var tableElement = $('#attribute-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '{!! route('attributes.searchData') !!}',
            data: function (d) {
                d.name = $('#name').val();
                d.group = $('#groups').val();
                d.status = $('#status').val();
            }
        },
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false },
            { data: 'name' },
            // { data: 'groups', orderable: false },
            {
                data: 'status',
                render: function (data) {
                    if (data == 0) {
                        return `<span class="bg-danger status-span">Khóa</span>`;
                    } else {
                        return `<span class="bg-success status-span">Hoạt động</span>`;
                    }
                }
            },
            {
                data: 'updated_at',
            },
            {
                data: 'created_by', orderable: false,
            },
            { data: 'action', orderable: false }
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                var column = this;
                var select = $(`#attribute-list .search-column th:eq(${this.index()}) select`);
                if (select.length && select.data('column')) {
                    select.append('<option value="">Tất cả</option>');
                    column_data[select.data('column')].forEach(function (el) {
                        select.append('<option value="' + el.id + '">' + el.name + '</option>');
                    });
                }
            });
        }
    });

    $(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

    $(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
        $('#name').val('');
		$('#groups').val('');
		$('#status').val('');
		$('.select2-dynamic').trigger('change');
		datatable.draw();
	})

    app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_ThuocTinh.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('attributes.importExcel') !!}";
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