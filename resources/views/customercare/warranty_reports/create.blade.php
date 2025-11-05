@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Báo cáo công việc bảo hành
@endsection

@section('content')
<div ng-controller="warrantyReport">
    @include('customercare.warranty_reports.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.customercare.WarrantyReportCost')
<script>
app.controller('warrantyReport', function($scope, $http, $location, $sce, $timeout) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.form = @json($warranty_work);
    $scope.form.products = @json($products);
    $scope.form.external_products = [];
    $scope.form.descriptions = [];
    for(let i = 0; i < $scope.form.products.length; i++) {
        for(let j = 0; j < $scope.form.products[i].recipe_products.length; j++) {
            $scope.form.external_products.push({
                warranty_work_product_id: $scope.form.products[i].recipe_products[j].external_id,
                external_products: []
            });

            $scope.form.descriptions.push({
                warranty_work_product_id: $scope.form.products[i].recipe_products[j].external_id
            });

        }
    }
    $scope.current_external_product_index = 0;
    $scope.current_description_index = 0;
    $scope.disabled = false;
    $scope.form.costs = [];
    $scope.warranty_work_id = {{$warranty_work->id}};
    $scope.addition_attachments = [];
    $scope.addError = {};

    $scope.error_group_id = null;

    $scope.group_id_current = null;

    @include('customercare.warranty_reports.formJS')

    $scope.submitData = function (status) {
        const data = $scope.getSubmitData(status);
        $scope.loading = true;

        const url = "{{ route('warrantyReport.store') }}";
        $.ajax({
            type: 'POST',
            url: url,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('warrantyReport.index') }}";
                    toastr.success('Thành công');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }

    $('#createDeviceErrorForm').submit(function(e) {
        e.preventDefault();
        let data = $scope.addError;
        data.group_ids = [$scope.group_id_current];
        data.error_group_id = $scope.error_group_id;

        $scope.loading = true;
        $scope.$apply();
        console.log(data);
        $.ajax({
            type: 'POST',
            url: "{{ route('deviceErrors.store') }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $scope.form.descriptions[$scope.current_description_index].device_error_id =  response.data.id;
                    $scope.device_errors.push( response.data);

                    $scope.form.descriptions[$scope.current_description_index].description_problem = response.data.description
                    $scope.form.descriptions[$scope.current_description_index].cause_analysis = response.data.reason
                    $scope.form.descriptions[$scope.current_description_index].how_to_fix = response.data.solution

                    $('#createDeviceError').modal('hide');
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });

    })


    $scope.changeDeviceErrorGroup = function (error_group_id) {
        $scope.error_group_id = error_group_id;
        if(error_group_id) {
            $scope.device_errors = $scope.device_error_groups.find(val => val.id == error_group_id).device_errors;
        } else {
            $scope.device_errors = [];
        }
        $scope.$applyAsync();
    }
})
</script>
@endsection
