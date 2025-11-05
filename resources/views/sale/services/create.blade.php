@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Tạo gói bảo dưỡng
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.services.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('service.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.sale.Service')
<script>
app.controller('Sale', function($scope) {
    $scope.loading = {};
    $scope.form = new Service({}, { mode: 'edit', scope: $scope});
    $scope.form.company_id = {{\Auth::user()->info->company_id}}
    $scope.form.company_work_price = {{ $company_work_price }}
    $scope.form.companies = @json($companies);
    $scope.arrayInclude = arrayInclude;

    @include('sale.services.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        let index = 0;
        $scope.form.groups.forEach(group => {
            group.products.forEach(product => {
                index++;
                data.append(`product_groups[${index}][group_id]`, group.id)
                data.append(`product_groups[${index}][product_id]`, product.id)
            })
        })
        $.ajax({
            type: 'POST',
            url: "{{ route('service.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('service.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    let copy = urlParams.get('service_id');

    if (copy) {
        sendRequest({
            type: 'GET',
            url: `/admin/sale/services/${copy}/copy`,
            success: function(response) {
                if(response.success) {
                    $scope.form = new Service(response.data.service, { mode: 'edit', scope: $scope});
                    $scope.form.companies = response.data.companies
                }
            },
        }, $scope);
    }
})
</script>
@endsection
