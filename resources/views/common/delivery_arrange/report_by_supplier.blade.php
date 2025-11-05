
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo cẩu hàng - bốc xếp theo nhà cung cấp
@endsection

@section('content')
    <div class="row" ng-controller="saleReport">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày</label>
                                <input class="form-control" date-form ng-model="form.startDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.startDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label  class="required-label">Đến ngày</label>
                                <input class="form-control" date-form ng-model="form.endDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.endDate %>
                                </span>
                            </div>
                        </div>

                        @if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty'))
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.company_id" ng-change="resetEmployee()">
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                <select class="form-control select2-customers-all" ng-model="form.customers" multiple>
                                    <option value="">Chọn nhà cung cấp</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu hạch toán</label>
                                <input class="form-control" ng-model="form.accounting">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Loại bốc xếp</label>
                                <select class="select2 form-control" ng-model="form.arrange_type">
                                    <option value="">Chọn loại bốc xếp</option>
                                    <option ng-repeat="a in arrangeDeliveries" ng-value="a.id">
                                        <% a.type_name %>
                                    </option>
                                </select>
                            </div>
                        </div>

{{--                        @if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty'))--}}
{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label>Công ty</label>--}}
{{--                                    <select class="form-control select2" ng-model="form.company_id" ng-change="resetEmployee()">--}}
{{--                                        <option value="">Chọn công ty</option>--}}
{{--                                        <option ng-repeat="c in companies" value="<% c.id %>"><% c.name %></option>--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endif--}}

                        <div class="col-md-3">
                            <button class="btn btn-info" ng-click="getCustomerDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary print-button" data-href="{{route('arrangeGood.printReportArrangeGoodBySupplier')}}" >
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button" data-href="{{route('arrangeGood.exportReportArrangeGoodBySupplier')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>
                    </div>

                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ngày</th>
                            <th>Phiếu hạch toán</th>
                            <th>Phiếu nhập/xuất</th>
                            <th>Khối lượng hàng (tấn)</th>
                            <th>Loại bốc xếp</th>
                            <th>Số tiền</th>
                        </tr>
                        <tr class="text-bold">
                            <td></td>
                            <td colspan="5" class="text-center">Tổng cộng</td>
                            <td class="text-right"><% sum_total_money %></td>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat-start="row in rows" class="text-bold">
                            <td><% row.stt %></td>
                            <td colspan="5">
                                <% row.supplier %>
                            </td>
                            <td class="text-right">
                                <% row.total_cost %>

                            </td>

                        </tr>
                        <tr ng-repeat="d in row.details">
                            <td><% d.stt %></td>
                            <td><% d.ngay_hach_toan %></td>
                            <td><a target="_blank" href="<% d.phieu_hach_toan_link %>">
                                    <% d.phieu_hach_toan %>
                                </a>
                            </td>

                            <td><a target="_blank" href="<% d.phieu_nhap_xuat_link %>">
                                    <% d.phieu_nhap_xuat %>
                                </a>
                            </td>
                            <td><% d.khoi_luong_hang %></td>
                            <td><% d.loai_boc_xep %></td>
                            <td class="text-right"><% d.so_tien %></td>

                        </tr>

                        <tr ng-repeat-end></tr>


                        <tr ng-if="!rows || !rows.length">
                            <td colspan="7">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right" ng-if="rows.length">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page"
                            max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹"
                            next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('saleReport', function ($scope, $http, $sce, $rootScope) {
            $scope.searchRequired = ['startDate', 'endDate'];
            $scope.rows = [];
            $scope.summary = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.arrangeDeliveries = @json($arrangeDeliveries);
            $scope.form = {};
            $scope.companies = @json($companies);

            $scope.getCustomerDebtDetailsData = function(page) {
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Vui lòng chọn ngày hạch toán');
                    return;
                }

                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('arrangeGood.reportArrangeGoodBySupplierSearchData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            $scope.total_items = response.total;
                            $scope.current.page = response.current_page;
                            $scope.sum_total_money = response.sum_total_money;
                            console.log($scope.rows);

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChanged = function () {
                $scope.getCustomerDebtDetailsData($scope.current.page);
            };

            $scope.trustAsHtml = function(html) {
                html = (""+html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };


            $scope.onClear = () => {
                $scope.form = {
                };
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.rows = [];
                $scope.total_debt = 0;
                $scope.total_debt_have = 0;
                $scope.$applyAsync();
            }


            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                if(!$scope.form.startDate && !$scope.form.endDate) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form), "_blank");
            })

        })
    </script>
@endsection
