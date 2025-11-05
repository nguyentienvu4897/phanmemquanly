@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách quy cách vận chuyển
@endsection
@section('content')
<div ng-cloak ng-controller="DeliverySpecification">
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
    @include('orders.delivery_specifications.modalCreateEdit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('orders.delivery_specifications.DeliverySpecification')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('DeliverySpecification.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', orderable: false, title: 'Quy cách vận chuyển'},
                {data: 'unit_name', orderable: false, title: 'ĐVT'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', orderable: false, title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'name', search_type: "text", placeholder: "Loại hình nộp"
                },
            ],
            create_link: "javascript: void(0);",
            print_link: "{{ route('DeliverySpecification.printList') }}",
            export_link: "{{ route('DeliverySpecification.exportList') }}"
        }).datatable;

    app.controller('DeliverySpecification', function ($scope) {
        $scope.canCreate = @json($canCreate);
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new DeliverySpecification({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            console.log(data);
            $.ajax({
                type: 'POST',
                url: "{{ route('DeliverySpecification.store') }}",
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
                        $('#create-delivery-specification').modal('hide');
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
                url: "{{ route('DeliverySpecification.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new DeliverySpecification(response.data);
                    });
                    $scope.titleModal = true;
                    $('#create-delivery-specification').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#table').on('click', ' .btn-add', function() {
            $scope.titleModal = false;
            $scope.form = new DeliverySpecification({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
            $('#create-delivery-specification').modal('show');
        })
    })
</script>
@include('partials.confirm')
@endsection
