@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Tạo bộ câu hỏi CSKH
@endsection

@section('content')
    <div ng-controller="CustomerCareQuestion">
        @include('customercare.customer_care_questions.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.CustomerCareQuestion')
    <script>
        app.controller('CustomerCareQuestion', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.form = new CustomerCareQuestion({}, {scope: $scope});
            $scope.arrayInclude = arrayInclude;
            $scope.types = @json(\App\Model\Customers\CustomerCareQuestion::TYPES);

            $scope.changeCheckBoxType3 = function (question) {
                question.type_answer_1 = 0;
                question.type_answer_2 = 0;
                $scope.$applyAsync();
            };

            $scope.submit = function () {
                $scope.loading = true;
                let data = $scope.form.submit_data;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('customerCareQuestions.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('customerCareQuestions.index') }}";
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
                });
            }
        })
    </script>
@endsection
