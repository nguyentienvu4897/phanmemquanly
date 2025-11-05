@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Phiếu giao công tác
@endsection
@section('content')
    <div ng-controller="Sale">
        @include('assign.assign_business.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('partials.classes.sale.firm.quotation.FirmQuotation')
    @include('assign.assign_business.AssignBusiness')
    @include('assign.payment_profile.PaymentProfile')
    @include('assign.payment_profile.PaymentProfileEmployee')
    @include('assign.payment_profile.PaymentProfileEmployeeDetail')
    @include('assign.payment_profile.PaymentProfileOtherCost')
    @include('assign.payment_profile.PaymentProfileTask')
    @include('assign.payment_profile.PaymentProfileJobRequest')
    @include('assign.payment_profile.PaymentProfileJobRequestDetail')

    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new PaymentProfile(@json($assignBusiness), {mode: 'show', scope: $scope});
            console.log($scope.form);

            $scope.business_types = [
                {id: 1, name: 'Phiếu công tác kỹ thuật'},
                {id: 2, name: 'Phiếu công tác khác'},
            ];

            $scope.jobassign_types = [
                {id: 1, name: 'Phiếu việc cần giao'},
                {id: 2, name: 'Phiếu đề xuất công viêệc'},
            ];

            $scope.types_car = [
                {
                    id: 1, text: 'Xe ngoài'
                },
                {
                    id: 2, text: 'Xe giao khoán KD'
                },
                {
                    id: 3, text: 'Xe công ty'
                }
            ];

            $scope.getTypeCar = function (type) {
                return $scope.types_car.find(val => val.id == type)?.text;
            }

            $scope.getDate = function(time) {
                return new Date(time);
            };

            $scope.getResultStatus = function (status) {
               if(status == 1) return 'Hoàn thành'
               if(status == 2) return 'Hủy'
               if(status == 3) return 'Dừng'
            }
        })
    </script>
@endsection
