@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
Chỉnh sửa hợp đồng dịch vụ - {{ $object->code }}
@endsection

@section('breadcrumb')
{{-- <div class="form-wizard-steps">
    <ul class="wizard-steps">
        <li class="wizard-steps-item" data-target="#step1">
            <a href="#tab1" data-toggle="tab"> <span class="step">1</span> <span class="title">Tạo báo
                    giá</span> </a>
        </li>
        <li data-target="#step2" class="wizard-steps-item">
            <a href="#tab2" data-toggle="tab"> <span class="step">2</span> <span class="title">Duyệt báo
                    giá</span> </a>
        </li>
        <li data-target="#step3" class="wizard-steps-item">
            <a href="#tab3" data-toggle="tab"> <span class="step">3</span> <span class="title">Gửi khách
                    hàng</span>
            </a>
        </li>
        <li data-target="#step4" class="wizard-steps-item active">
            <a href="#tab4" data-toggle="tab"> <span class="step">4</span> <span class="title">Tạo hợp đồng
                    <br></span></a>
        </li>
        <li data-target="#step5" class="wizard-steps-item">
            <a href="#tab4" data-toggle="tab"> <span class="step">5</span> <span class="title">Duyệt hợp
                    đồng <br></span></a>
        </li>
    </ul>
</div> --}}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.service_contracts.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    var searchEmployeeType = 'Duyệt hợp đồng';
    var searchEmployeeLevel = 1;
    var role_by_company_current = true;
</script>
@include('partials.classes.sale.ServiceContract')
<script>
    app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
        $scope.isEdit = true;

        $scope.form = new ServiceContract(@json($data), 'edit', $scope);
        $scope.form.mode = 'edit';

        console.log($scope.form.items);
        $scope.submitData = function (status = 2) {
            var url = "{{ route('serviceContract.update', $object->id) }}";
            $scope.submitDataToServer(status, url, 'PUT');
        }

        @include('sale.service_contracts.formJs')
        @include('partials.modals.js.searchEmployeeJs')
    });
</script>
@endsection
