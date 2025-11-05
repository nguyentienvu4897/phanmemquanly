@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Danh mục thu nộp ngân sách
@endsection
@section('content')
<div ng-cloak ng-controller="RevenueCollectionCategory">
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
    @include('orders.revenue_collection_categories.modalCreateEdit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('orders.revenue_collection_categories.RevenueCollectionCategory')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('RevenueCollectionCategory.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'index', orderable: false, title: 'STT'},
                {data: 'type_name', orderable: false, title: 'Loại hình nộp'},
                {data: 'account_number', orderable: false, title: 'Tài khoản'},
                {data: 'subsection_code', orderable: false, title: 'Mã tiểu mục'},
                {data: 'created_by', orderable: false, title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'status', orderable: false, title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'type_name', search_type: "text", placeholder: "Loại hình nộp"
                },
            ],
            create_link: "javascript: void(0);",
            print_link: "{{ route('RevenueCollectionCategory.printList') }}",
            export_link: "{{ route('RevenueCollectionCategory.exportList') }}"
        }).datatable;

    app.controller('RevenueCollectionCategory', function ($scope) {
        $scope.canCreate = @json($canCreate);
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new RevenueCollectionCategory({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            $.ajax({
                type: 'POST',
                url: "{{ route('RevenueCollectionCategory.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        if (response.data.parent_id == null) {
                            $scope.form.parents.push(response.data);
                        }
                        console.log($scope.form.parents);
                        $scope.loading = false;
                        datatable.draw();
                        $scope.errors = [];
                        $('#create-revenue-collection-category').modal('hide');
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
                url: "{{ route('RevenueCollectionCategory.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new RevenueCollectionCategory(response.data);
                    });
                    $scope.titleModal = true;
                    $scope.errors = [];
                    $('#create-revenue-collection-category').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#table').on('click', ' .btn-add', function() {
            $scope.titleModal = false;
            $scope.form = new RevenueCollectionCategory({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
            $('#create-revenue-collection-category').modal('show');
        })
    })
</script>
@include('partials.confirm')
@endsection
