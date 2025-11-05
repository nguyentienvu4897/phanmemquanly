@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Thông tin hỗ trợ hạch toán
@endsection

@section('content')
    <div ng-controller="SupportAccounting">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6" ng-class="{ 'offset-md-2': !form.departments_support.length }">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng</label>
                            <div class="form-control">{!! $contract->link !!}</div>
                        </div>
                    </div>
                    <div class="col-md-12"></div>
                    @include('partials.sale.support_accounting.index')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.SupportAccounting')
    <script>
        app.controller('SupportAccounting', function ($scope) {
            $scope.loading = {};
            $scope.form = new SupportAccounting(@json($data));
            console.log($scope.form);
            $scope.isPreview = true;
        });
    </script>
@endsection
