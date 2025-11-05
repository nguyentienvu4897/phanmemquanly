@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
   Sửa phiếu CSKH
@endsection

@section('content')
    <div ng-controller="CustomerCareBill">
        @include('customercare.customer_care_bills.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.CustomerCareBill')
    <script>
        app.controller('CustomerCareBill', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.form = new CustomerCareBill(@json($customerCareBill), { mode: 'edit', scope: $scope});
            $scope.arrayInclude = arrayInclude;

            $scope.changeCustomerCareType = function (type) {
                $.ajax({
                    url: "{{route('customerCareQuestions.getQuestionByType')}}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        type: type,
                        customer_care_bill_id: {{$customerCareBill->id}},
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.customerCareQuestions = response.data;

                            if(! response.data.length) {
                                $scope.form.questions = null;
                            }

                            if($scope.customerCareQuestions[0]) {
                                $scope.form.customer_care_question_id = $scope.customerCareQuestions[0]['id'];
                                $scope.form.questions = $scope.customerCareQuestions.find(val => val.id == $scope.customerCareQuestions[0]['id']).questions;
                            }

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.changeCustomerCareType2 = function (type) {
                $.ajax({
                    url: "{{route('customerCareQuestions.getQuestionByType')}}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        type: type,
                        customer_care_bill_id: {{$customerCareBill->id}},
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.customerCareQuestions = response.data;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.changeCustomerCareQuestion = function (id) {
                $scope.form.questions = $scope.customerCareQuestions.find(val => val.id == id).questions;
            }

            $(document).ready(function () {
                $scope.changeCustomerCareType2($scope.form.customer_care_type)
            });

            $scope.submit = function() {
                $scope.loading = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('customerCareBills.update', ['id' => $customerCareBill->id]) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('customerCareBills.index') }}";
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
                        $scope.$applyAsync();
                    }
                });
            }

            @include('partials.modals.js.locationJs')
            @include('partials.modals.js.searchCustomerJs')
            @include('customercare.customer_care_bills.formJS')
        })
    </script>
@endsection
