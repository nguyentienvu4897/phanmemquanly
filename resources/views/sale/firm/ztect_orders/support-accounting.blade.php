@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
{{ $title }}: {{ $contract->code }}
@endsection

@section('content')
    <div ng-controller="Contract">

        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Khách hàng - Hợp đồng</h4>
                <div class="ml-auto">
                    {{ $contract->employee_create->info->fullname .' - '. $contract->created_at->format('d/m/Y H:i')}}
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control"
                                   value="{{ $contract->customer->code. ' - '.  $contract->customer_name }}"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số hợp đồng</label>
                            <div class="form-control">{!! $contract->link !!}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id"
                                        ng-selected="{{$contract->price_type }} == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Thông tin hạch toán</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="@if(!\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán')) offset-md-2 @endif col-md-4">
                        @include('sale.firm.accounting.basic-info')
                    </div>
                    <div class="col-md-4">
                        @include('sale.firm.accounting.department-main')
                        @include('sale.firm.accounting.departments-support')
                    </div>
                    @if(\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán'))
                        <div class="col-md-4">
                            @include('sale.firm.accounting.business-result')
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.log_approves.length">
            <div class="card-header">
                <h4>Lịch sử duyệt</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th>Tài khoản</th>
                        <th>Nội dung</th>
                        <th>Hành động</th>
                        <th>Thời gian</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="l in form.log_approves">
                        <td>
                            <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                        </td>
                        <td>
                            <% l.note %>
                        </td>
                        <td>
                            <% l.type %>
                        </td>
                        <td>
                            <% l.created_date %>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <br>
        </div>

        <div class="text-right">
            @if($contract->canApprove())
                <button type="button" class="btn btn-info btn-cons"
                        ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
                <button type="button" class="btn btn-success btn-cons"
                        ng-click="approve(true)" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="approve(false)" ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    Không duyệt
                </button>
            @endif
            <a href="{{ route('zt.firmContract.index', ['contract_type' => 8, 'type' => 'all']) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
        @include('partials.modals.searchEmployee')
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmSupportAccounting')
    <script>
        const searchEmployeeType = 'Duyệt hợp đồng';
        const searchEmployeeLevel = 2;
        app.controller('Contract', function ($scope) {
            $scope.loading = {};
            $scope.form = new FirmSupportAccounting(@json($support_accounting), {scope: $scope});
            $scope.price_types = price_types;
            $scope.form.log_approves = @json($contract['log_approves']);
            $scope.isPreview = true;

            @include('sale.firm.zt_accounting.formJs');
        });
    </script>
@endsection
