@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Chi tiết hợp đồng bán đầu kỳ
@endsection

@section('content')
    <div ng-controller="openingContractsShow">
        <style>

            .icon-remove-column {
                position: absolute;
                top: -3px;
                right: 2px;
                cursor: pointer;
            }

            .form-tag .tags {
                border-radius: 5px;
            }

            .form-tag .tags .tag-list li {
                /* background-color: #e4e4e4;
                background: none; */
                background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
            }
        </style>

        @include('partials.modals.searchCustomer')
        @include('partials.modals.deliveryPlace')

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Số hợp đồng</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" ng-model="form.code" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.code[0] %></strong>
                            </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Ngày ký</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control" date-form type="text" ng-model="form.sign_day" disabled>
                                            <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.sign_day[0] %></strong>
                            </span>
                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Ghi chú</label>
                                    <input class="form-control" ng-model="form.note" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin khách hàng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Khách hàng..."
                                               value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
                                        <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" type="text"
                                           ng-value="form.customer.address" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="hasErr && errors['customer_address']">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control telephone-input" type="text"
                                           ng-value="form.customer.mobile" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="hasErr && errors['customer_mobile']">
                                <strong><% errors['customer_mobile'][0] %></strong>
                            </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <div class="text-right">
            <a href="{{ route('openingContracts.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.accounting.OpeningContract')

    <script>
        app.controller('openingContractsShow', function($scope) {
            $scope.loading = {};

            $scope.form = new OpeningContract(@json($object), { mode: 'edit', scope: $scope});
            console.log($scope.form);
            $scope.arrayInclude = arrayInclude;
            @include('accounting.opening_contracts.formJs')

                $scope.submit = function() {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                console.log(data);
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('openingContracts.update', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('openingContracts.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            @include('partials.modals.js.DeliveryPlace')
            @include('partials.modals.js.searchCustomerJs')
        })
    </script>
@endsection
