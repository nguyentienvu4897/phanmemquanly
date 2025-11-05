@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Cập nhật báo cáo công việc bảo hành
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
        app.controller('warrantyReport', function($scope, $http, $location, $timeout) {
            $scope.data_loading = {};
            $scope.loading = false;
            $scope.disabled = false;
            $scope.form = @json($warranty_report);
            $scope.description_tmps = @json($descriptions);
            $scope.external_products_tmps = @json($warranty_report->externalProducts);
            $scope.form.costs.forEach((cost, index) => {
                $scope.form.costs[index] = new WarrantyReportCost(cost, $scope);
            })
            $scope.form.products = @json($products);

            $scope.addError = {};
            $scope.group_id_current = null;

            // thay doi
            $scope.form.external_products = [];
            $scope.form.descriptions = $scope.description_tmps;

            for(let i = 0; i < $scope.form.products.length; i++) {
                for(let j = 0; j < $scope.form.products[i].recipe_products.length; j++) {
                    let external_products = $scope.external_products_tmps.filter(val=> val.warranty_work_product_id == $scope.form.products[i].recipe_products[j].external_id);
                    for(let i = 0; i < external_products.length; i++) {
                        external_products[i].vat_percent = Number(external_products[i].vat_percent) || 0
                        external_products[i].quantity = Number(external_products[i].quantity) || 0
                        external_products[i].price = Number(external_products[i].price) || 0
                    }
                    $scope.form.external_products.push({
                        warranty_work_product_id: $scope.form.products[i].recipe_products[j].external_id,
                        external_products: external_products
                    });

                }
            }

            $scope.current_external_product_index = 0;
            $scope.current_description_index = 0;

            console.log($scope.form.external_products);
            console.log($scope.form.descriptions);

            $scope.addition_attachments = [];
            $scope.attachments_delete = [];
            $scope.removeFileUploaded = function (file) {
                $scope.form.attachments = $scope.form.attachments.filter(a => a.id !== file.id);
                $scope.attachments_delete.push(file.id)
            }

            @include('customercare.warranty_reports.formJS')
            if ($scope.form.costs.length) {
                let used = [];
                $scope.form.costs.forEach(val => {
                    if (val.cost_id) used.push(val.cost_id);
                })
                const available_types = $scope.all_costs.filter(val => !arrayInclude(used, val.id));
                $scope.form.costs.forEach((c, i) => {
                    $scope.form.costs[i].available_types = available_types;
                    const cost = $scope.all_costs.find(a => a.id == c.cost_id)
                    $scope.form.costs[i].available_types.push(cost)
                })
            }
            $scope.submitData = function (status) {
                const data = $scope.getSubmitData(status);
                data.attachments_delete = $scope.attachments_delete;
                $scope.loading = true;

                const url = "{{ route('warrantyReport.update', $warranty_report->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('warrantyReport.index') }}";
                            toastr.success('Cập nhật thành công');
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
