@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Cập nhật đề nghị thanh toán chi phí đi bảo hành
@endsection

@section('content')
    <div ng-controller="warrantyReport">
        @include('customercare.warranty_payment_requests.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.WarrantyPaymentRequestDetail')
    @include('partials.classes.customercare.WarrantyReportCost')
    <script>
        app.controller('warrantyReport', function($scope, $http, $location, $timeout) {
            $scope.data_loading = {};
            $scope.loading = false;
            $scope.form = @json($warranty_payment_request);
            console.log($scope.form);
            $scope.form.costs.forEach((cost, index) => {
                $scope.form.costs[index] = new WarrantyReportCost(cost, $scope);
            })

            $scope.form.warranty_reports.forEach((warranty_report, index) => {
                $scope.form.warranty_reports[index] = new WarrantyPaymentRequestDetail(warranty_report, $scope);
            })
            
            $scope.addition_attachments = [];
            $scope.attachments_delete = [];
            $scope.removeFileUploaded = function (file) {
                $scope.form.attachments = $scope.form.attachments.filter(a => a.id !== file.id);
                $scope.attachments_delete.push(file.id)
            }
            @include('customercare.warranty_payment_requests.formJS')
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
                $scope.loading = true;

                const url = "{{ route('warrantyPaymentRequest.update', $warranty_payment_request->id) }}";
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
                            window.location.href = "{{ route('warrantyPaymentRequest.index') }}";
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
        })
    </script>
@endsection
