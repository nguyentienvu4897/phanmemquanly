@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
{{-- Tạo báo giá {{ $quotation_type == 4 ? 'hãng' : 'dự án' }} {{ $type === 'template' ? 'mẫu tổng hợp' : '' }} --}}
Tạo báo giá mẫu tổng hợp
@endsection

@section('content')
<div ng-controller="Sale">
    @if($type === 'template')
    @include('sale.project_quotations.form_template')
    @else
    @include('sale.project_quotations.form')
    @endif
</div>

@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.sale.Product')
@include('partials.classes.sale.TmpProduct')
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ProjectQuotation')
<script>
app.controller('Sale', function($scope, $http, $sce) {
    $scope.loading = {};
    $scope.form = new ProjectQuotation({}, {mode: 'edit', scope: $scope});
    $scope.form.quotation_type = {{ $quotation_type }};
    $scope.form.isCopy = false;
    $scope.form.is_template = {{ $type === 'template' ? 1 : 0  }};

    $scope.form.department_main = @json($department_main);
    $scope.form.departments_support = @json($departments_support);

    $scope.submitData = function (status = 3, tmp = false) {
        $scope.errors = {};
        let quotationSubmit = $scope.form.submit_data;
        quotationSubmit.append('status', status);
        $scope.loading.submit = true;
        let url = "{{ route('ProjectQuotation.store') }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: quotationSubmit,
            success: function(response) {
                if (response.success) {
                    if (status == 3 && tmp) window.location.href = "/admin/sale/project_quotations/" + response.data.id + "/edit";
                    else window.location.href = "{{ route('ProjectQuotation.index') }}?type={{$type}}&quotation_type={{$quotation_type}}";
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    };

    @include('sale.project_quotations.formJs')

    let copy = getParam('copy');

    if (copy) {
        $scope.form.isCopy = true;
        $scope.$applyAsync();
        $scope.chooseQuotation({id: copy}, '{{$type}}')
    }
})
</script>
@endsection
