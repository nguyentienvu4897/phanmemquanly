@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Hệ số công nghệ theo nhóm hàng hóa
@endsection
@section('content')
<div ng-cloak ng-controller="BenefitRate">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="button-tool text-right">
                        <a id="button-create-benefit-rate" href="#create-benefit-rate" class="btn btn-info" data-toggle="modal">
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
    @include('common.benefit_rates.modalPopup')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('common.benefit_rates.BenefitRate')
<script>
    let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('benefit_rates.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', orderable: false, title: 'Loại hệ số'},
                {data: 'coefficient', title: 'Hệ số'},
                {data: 'product_groups', title: 'Nhóm hàng hóa'},
                {data: 'created_by', orderable: false, title: 'Người tạo'},
                {data: 'updated_by', orderable: false, title: 'Người sửa'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'company_id', search_type: "select", placeholder: "Công ty",
                    column_data: @json(App\Model\Common\Company::getForSelect())
                },
                {data: 'name', search_type: "text", placeholder: "Loại tỷ lệ hưởng"},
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

    app.controller('BenefitRate', function ($scope) {
        $scope.loading = false;
        $scope.errors = [];
        $scope.form = new BenefitRate({}, {$scope: $scope});
        $scope.groups = @json(\App\Model\Product\Group::getForSelect());

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            console.log(data);
            $.ajax({
                type: 'POST',
                url: "{{ route('benefit_rates.store') }}",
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
                        $('#create-benefit-rate').modal('hide');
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
                url: "{{ route('benefit_rates.edit') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: id},
                success: function(response) {
                    $scope.form = new BenefitRate(response.data, {$scope: $scope});
                    $('.product_groups').val($scope.form.product_groups).trigger('change');
                    $scope.$apply();
                    $scope.titleModal = true;
                    $('#create-benefit-rate').modal('show');
                }
            })
        })

        $('#button-create-benefit-rate').on('click', function() {
            $scope.titleModal = false;
            $scope.form = new BenefitRate({}, {$scope: $scope});
            $scope.form.product_groups = [];
            $('.product_groups').val($scope.form.product_groups).trigger('change');
            $scope.errors = [];
            $scope.$apply();
        })
    })
</script>
@include('partials.confirm')
@endsection
