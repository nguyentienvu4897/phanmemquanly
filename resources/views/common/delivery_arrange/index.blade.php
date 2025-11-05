@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý giá bốc xếp hàng hóa
@endsection
@section('content')
<div ng-cloak ng-controller="ArrangeDelivery">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right" ng-show="canCreate">
                        <a id="button-create-arrange-delivery" href="#create-arrange-delivery" class="btn btn-info" data-toggle="modal">
                            <i class="fa fa-plus"></i>
                            Thêm mới
                        </a>
                    </div>
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('common.delivery_arrange.modalPopup')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('common.delivery_arrange.ArrangeDelivery')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('arrangeGood.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'company', orderable: false, title: 'Công ty'},
                {data: 'type_name', orderable: false, title: 'Loại bốc xếp'},
                {data: 'price', title: 'Đơn giá thuê ngoài'},
                {data: 'company_price', title: 'Đơn giá công ty'},
                {data: 'created_by', orderable: false, title: 'Người tạo'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'updated_by', orderable: false, title: 'Người sửa'},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'company_id', search_type: "select", placeholder: "Công ty",
                    column_data: @json(App\Model\Common\Company::getForSelect())
                },
                {data: 'type_name', search_type: "text", placeholder: "Loại bốc xếp"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {
                    data: 'updated_by', search_type: "select", placeholder: "Người sửa",
                    column_data: EMPLOYEES
                },
            ],
        }).datatable;

    app.controller('ArrangeDelivery', function ($scope) {
        $scope.canCreate = @json($canCreate);
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new ArrangeDelivery({}, {$scope: $scope});

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            $.ajax({
                type: 'POST',
                url: "{{ route('arrangeGood.store') }}",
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
                        $('#create-arrange-delivery').modal('hide');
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
                url: "{{ route('arrangeGood.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.$apply(function() {
                        $scope.form = new ArrangeDelivery(response.data);
                    });
                    $scope.titleModal = true;
                    $('#create-arrange-delivery').modal('show');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            })
        })

        $('#button-create-arrange-delivery').on('click', function() {
            $scope.titleModal = false;
            $scope.form = new ArrangeDelivery({}, {$scope: $scope});
            $scope.errors = [];
            $scope.$applyAsync();
        })
    })
</script>
@include('partials.confirm')
@endsection
