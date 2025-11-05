@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách khu vực
@endsection
@section('content')
<div ng-cloak ng-controller="Areas">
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
    @include('common.areas.modalCreateEdit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('common.areas.Area')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('areas.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', orderable: false, title: 'Tên khu vực'},
                {data: 'nation_name', orderable: false, title: 'Quốc gia'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', orderable: false, title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'nation_id', search_type: "select", placeholder: "Quốc gia",
                    column_data: @json(\App\Model\Common\Nation::getForSelect())
                },
                {
                    data: 'name', search_type: "text", placeholder: "Tên khu vực"
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 0, name: "Khóa"}, {id: 1, name: "Hoạt động"}],
                },
            ],
            create_link: "javascript: void(0);",
            print_link: "{{ route('areas.printList') }}",
            export_link: "{{ route('areas.exportList') }}"
        }).datatable;

    app.controller('Areas', function ($scope) {
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new Area({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            console.log(data);
            $.ajax({
                type: 'POST',
                url: "{{ route('areasStore') }}",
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
                        $('#area-modal').modal('hide');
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
                url: "{{ route('areasEdit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new Area(response.data);
                    });
                    $scope.titleModal = true;
                    $('#area-modal').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#table').on('click', ' .btn-add', function() {
            $scope.titleModal = false;
            $scope.form = new Area({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
            $('#area-modal').modal('show');
        })
    })
</script>
@include('partials.confirm')
@endsection
