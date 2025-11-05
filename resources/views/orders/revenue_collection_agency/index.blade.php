@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh sách đơn vị thu ngân sách
@endsection
@section('content')
<div ng-cloak ng-controller="RevenueCollectionAgency">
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
    @include('orders.revenue_collection_agency.modalCreateEdit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('orders.revenue_collection_agency.RevenueCollectionAgency')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('RevenueCollectionAgency.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'revenue_unit_code', orderable: false, title: 'Mã đơn vị thu'},
                {data: 'revenue_unit_name', orderable: false, title: 'Tên đơn vị thu'},
                {data: 'treasury_fullname', orderable: false, title: 'Kho bạc'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', orderable: false, title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'revenue_unit_id', search_type: "select", placeholder: "Đơn vị thu",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
                {
                    data: 'treasury_id', search_type: "select", placeholder: "Kho bạc",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
            ],
            create_link: "javascript: void(0);",
            print_link: "{{ route('RevenueCollectionAgency.printList') }}",
            export_link: "{{ route('RevenueCollectionAgency.exportList') }}"
        }).datatable;

    app.controller('RevenueCollectionAgency', function ($scope) {
        $scope.canCreate = @json($canCreate);
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new RevenueCollectionAgency({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            console.log(data);
            if (data.revenue_unit_code && data.treasury_code && data.revenue_unit_code == data.treasury_code) {
                toastr.warning('Đơn vị thu đang trùng với Kho bạc!');
                $scope.loading = false;
            } else {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('RevenueCollectionAgency.store') }}",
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
                            $('#create-revenue-collection-agency').modal('hide');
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
        }

        $('#table-list').on('click', '.edit-item', function() {
            let id = datatable.row( $(this).parents('tr') ).data().id;
            $.ajax({
                type: "POST",
                url: "{{ route('RevenueCollectionAgency.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new RevenueCollectionAgency(response.data);
                    });
                    $scope.titleModal = true;
                    $('#create-revenue-collection-agency').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#table').on('click', ' .btn-add', function() {
            $scope.titleModal = false;
            $scope.form = new RevenueCollectionAgency({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
            $('#create-revenue-collection-agency').modal('show');
        })
    })
</script>
@include('partials.confirm')
@endsection
