@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Chi tiết kết chuyển chi phí phải trả
@endsection

@section('content')
    <div ng-controller="closing">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Năm</label>
                                    <select class="form-control select2" ng-model="form.year" disabled>
                                        <option value="">Chọn năm</option>
                                        <option ng-repeat="year in years" ng-value="year.id" ng-selected="year.id == form.year">
                                            <% year.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tình đến ngày</label>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control" date-form type="text" ng-model="form.to_date" disabled>
                                            <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày hạch toán</label>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control" date-form type="text" ng-model="form.date_accounting" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Phòng ban</label>
                                    <select class="form-control select2" ng-model="form.department_id" disabled>
                                        <option value="">Chọn phòng ban</option>
                                        <option ng-repeat="d in departments" ng-value="d.id" ng-selected="d.id == form.department_id">
                                            <% d.name %>
                                        </option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Xuất hóa đơn</label>
                                    <select class="form-control" ng-model="form.has_invoice" disabled>
                                        <option value="">Xuất hóa đơn</option>
                                        <option value="1" ng-selected="form.has_invoice == 1">Có</option>
                                        <option value="0" ng-selected="form.has_invoice == 0">Không</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ghi chú</label>
                                    <input class="form-control" ng-model="form.note">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Mã vụ việc</th>
                                                <th>Tài khoản nợ</th>
                                                <th>Tài khoản có</th>
                                                <th>Số tiền</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-if="form.details.length > 0" ng-repeat="detail in form.details track by $index">
                                                <td class="text-left v-align-middle"><% $index + 1 %></td>
                                                <td class="v-align-middle">
                                                    <select class="form-control" ng-select2 ng-model="detail.work_id" style="width: 200px;" disabled>
                                                        <option value="">Chọn mã vụ việc</option>
                                                        <option ng-repeat="t in works track by $index" ng-value="t.id" ng-selected="t.id == detail.work_id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td class="text-left v-align-middle">3351</td>
                                                <td class="text-left v-align-middle"><% form.has_invoice == 1 ? 33481 : 33483 %></td>
                                                <td class="text-right v-align-middle">
                                                    <% detail.debt_money | number:0 %>
                                                </td>
                                            </tr>
                                            <tr ng-if="form.details.length == 0">
                                                <td>Không có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    @include('partials.classes.accounting.ClosingEntry')
    <script>
        let WORKS = @json(\App\Model\Accounting\Work::getForEmployeeSelect());
        app.controller('closing', function($scope) {
            $scope.loading = {};

            $scope.form = new ClosingEntry(@json($data), { mode: 'show', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            @include('accounting.closing_entries.formJs')

        })
    </script>
@endsection
