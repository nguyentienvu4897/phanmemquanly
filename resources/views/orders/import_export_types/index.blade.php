@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách loại hình XNK
@endsection
@section('content')
<div ng-cloak ng-controller="ImportExportType">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block" id="table">
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('orders.import_export_types.modalCreateEdit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('orders.import_export_types.ImportExportType')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('ImportExportType.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', orderable: false, title: 'Mã loại hình'},
                {data: 'type_name', orderable: false, title: 'Tên loại hình'},
                {data: 'combined_declaration', orderable: false, title: 'Khai kết hợp', disable: 'disabled'},
                {data: 'instruct_using', orderable: false, title: 'Hướng dẫn sử dụng', width: "30%"},
                {data: 'note', orderable: false, title: 'Ghi chú'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã loại hình"},
                {data: 'type_name', search_type: "text", placeholder: "Tên loại hình"},
                {
                    data: 'combined_declaration', search_type: "select", placeholder: "Khai kết hợp",
                    column_data: [
                        {
                            id: "0",
                            value: "0",
                            name: "Không"
                        },
                        {
                            id: "1",
                            value: "1",
                            name: "Có"
                        },
                    ]
                },
            ],
            create_link: "javascript: void(0);",
            print_link: "{{ route('ImportExportType.printList') }}",
            export_link: "{{ route('ImportExportType.exportList') }}"
        }).datatable;

    app.controller('ImportExportType', function ($scope) {
        $scope.canCreate = @json($canCreate);
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new ImportExportType({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            $.ajax({
                type: 'POST',
                url: "{{ route('ImportExportType.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $scope.loading = false;
                        datatable.draw();
                        $scope.errors = [];
                        $('#create-import-export-type').modal('hide');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading = false;
                    }
                },
                error: function () {
                    $scope.loading = false;
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            }, $scope);
        }

        $('#table-list').on('click', '.edit-item', function() {
            let id = datatable.row( $(this).parents('tr') ).data().id;
            $.ajax({
                type: "POST",
                url: "{{ route('ImportExportType.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new ImportExportType(response.data);
                    });
                    $scope.titleModal = true;
                    $('#create-import-export-type').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#table').on('click', ' .btn-add', function() {
            $scope.titleModal = false;
            $scope.form = new ImportExportType({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
            $('#create-import-export-type').modal('show');
        })
    })
</script>
@include('partials.confirm')
@endsection
