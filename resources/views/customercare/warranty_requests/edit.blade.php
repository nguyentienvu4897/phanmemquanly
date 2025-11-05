@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Tạo phiếu yêu cầu bảo hành
@endsection

@section('content')
    <div ng-controller="WarrantyRequest">
        @include('customercare.warranty_requests.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('WarrantyRequest', function($scope, $http, $location, $sce) {
            $scope.data_loading = {};
            $scope.loading = false;
            $scope.form = @json($warranty_request);

            $scope.form.products = @json($products);
            console.log($scope.form.products);


            $scope.form.products = @json($products);
            $scope.contactInfos = @json($contactInfos);
            $scope.phones = @json($phones);
            console.log($scope.contactInfos);
            @include('partials.modals.js.locationJs')
            @include('partials.modals.js.searchCustomerJs')
            @include('customercare.warranty_requests.formJS')
            @include('partials.modals.js.searchProductWarrantyNewJs')

            $scope.submitData = function (status) {
                const data = $scope.getSubmitData(status);
                $scope.loading = true;

                const url = "{{ route('warrantyRequest.update', $warranty_request->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('warrantyRequest.index') }}";
                            toastr.success('Cập nhật thông tin thành công');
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

            // thêm nhanh sđt với kh là cá nhân
            $('#createCustomerPhoneForm').submit(function(e) {
                e.preventDefault();
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('customer.createPhoneCustomer') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        phone: $scope.phone,
                        customer_id: $scope.form.customer.id,
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.customer_mobile = $scope.phone;
                            $scope.phones = response.data.mobile.split(", ");
                            $("#createCustomerPhone").modal('hide');
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading = false;
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading = false;
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            })

            @include('customercare.warranty_requests.searchContactJs')
        })
    </script>
@endsection
