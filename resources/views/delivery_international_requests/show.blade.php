@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
Chi tiết yêu cầu vận chuyển quốc tế {{$objects->code}}
@endsection

@section('content')
    <div ng-controller="Order">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            <% form.creator %> - <% form.created_at %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="tab-content tab-custom">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label ng-class="{'required-label': !form.invoice2_id }">Hợp đồng nhập khẩu</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                                ng-model="form.buy_contract2_code" disabled>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.buy_contract2_id[0] %></strong>
                                    </span>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label ng-class="{'required-label': !form.buy_contract2_code }">Invoice</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Invoice..."
                                                ng-model="form.invoice2_code" disabled>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['invoice2_id'][0] %></strong>
                                    </span>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Cảng xuất</label>
                                        <select class="form-control select2-dynamic" ng-model="form.start_port_id" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                            <option ng-repeat="sp in form.start_ports" ng-value="sp.id"
                                                ng-selected="form.start_port_id == sp.id">
                                                <% sp.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" >
                                            <strong><% errors['start_port_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Cảng nhập</label>
                                        <select class="form-control select2-dynamic" ng-model="form.end_port_id" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                            <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.end_port_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" >
                                            <strong><% errors['end_port_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Thời gian giao</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Thời gian giao..."
                                                ng-model="form.delivery_time" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.delivery_time[0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Điều khoản giao hàng</label>
                                        <select class="form-control select2-dymanic" ng-model="form.delivery_condition_id" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                            <option value="">Điều kiện giao hàng</option>
                                            <option ng-repeat="s in form.delivery_conditions" value="<% s.id %>" ng-selected="s.id == form.delivery_condition_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" >
                                            <strong><% errors['delivery_conditions'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Địa chỉ lấy hàng</label>
                                        <select class="form-control select2-dymanic" ng-model="form.address" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                            <option value="">Địa chỉ</option>
                                            <option ng-repeat="s in form.addresses" value="<% s.address %>" ng-selected="s.address == form.address">
                                                <% s.address %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" >
                                            <strong><% errors['address'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Phương thức giao</label>
                                        <select class="form-control select2-dynamic" ng-model="form.method" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                            <option ng-repeat="m in shipping_methods" ng-value="m.id"
                                                ng-selected="form.method == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" >
                                            <strong><% errors['order_shipping_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Hạn báo giá</label>
                                        <div class="form-group">
                                            <input class="form-control date" ng-model="form.date_deadline"
                                                placeholder="Chọn ngày..." ng-disabled="isShow === 'edit' || isShow === 'show'">
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.date_deadline[0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ghi chú</label>
                                        <input type="text" class="form-control" ng-model="form.note" ng-disabled="isShow === 'edit' || isShow === 'show'" />
                                    </div>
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
                                    <div class="table-responsive basic-table">
                                        <table class="table table-condensed table-bordered table-head-border table-hover">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th>Quy cách vận chuyển <span class="text-danger">(*)</span></th>
                                                    <th>Số lượng <span class="text-danger">(*)</span></th>
                                                    <th>Đơn vị</th>
                                                    <th>Ghi chú</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="v-align-middle"><b>I</b></td>
                                                    <td colspan="4" class="text-center v-align-middle"><b>Nguyên cont</b>
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="(ck, c) in form.cont">
                                                    <td class="v-align-middle"><% ck + 1 %></td>
                                                    <td class="v-align-middle">
                                                        <div class="d-flex align-items-center">
                                                            <div class="input-group mb-0">
                                                                <select ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control select2-dynamic" ng-model="c.cont_delivery" ng-change="c.changeDelivery(delivery_specifications)">
                                                                    <option ng-repeat="co in delivery_specifications" ng-value="co.id"
                                                                        ng-selected="c.cont_delivery == co.id">
                                                                        <% co.name %>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['cont.' + ck + '.delivery_specification_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" only-number decimal-upto-2="2" ng-model="c.qty">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['cont.' + ck + '.quantity'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" ng-model="c.unit_name" disabled>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" type="text" ng-model="c.note">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['cont.' + ck + '.note'][0] %></strong>
                                                        </span>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="v-align-middle"><b>II</b></td>
                                                    <td colspan="4" class="text-center v-align-middle"><b>Hàng rời, lẻ</b>
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="(sk, s) in form.separate">
                                                    <td class="v-align-middle"><% sk + 1 %></td>
                                                    <td class="v-align-middle">
                                                        <div class="d-flex align-items-center">
                                                            <div class="input-group mb-0">
                                                                <select ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control select2-dynamic" ng-model="s.cont_delivery"(delivery_specifications)">
                                                                    <option ng-repeat="co in delivery_specifications" ng-value="co.id"
                                                                        ng-selected="s.cont_delivery == co.id">
                                                                        <% co.name %>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['separate.' + sk + '.delivery_specification_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" only-number decimal-upto-2="2" ng-model="s.qty">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['separate.' + sk + '.quantity'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" ng-model="s.unit_name" disabled>
                                                    </td>
                                                    <td>
                                                        <input ng-disabled="isShow === 'edit' || isShow === 'show'" class="form-control" type="text" ng-model="s.note">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['separate.' + sk + '.note'][0] %></strong>
                                                        </span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <span ng-if="errors['cont'][0] && errors['separate'][0]" class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['separate'][0] %></strong>
                                        </span>
                                        <span ng-if="!(errors['cont'][0] && errors['separate'][0])" class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['separate'][0] %></strong>
                                            <strong><% errors['cont'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <div class="text-right">
            @if ($objects->canEdit())
                <a href="{{ route('delivery_international_requests.edit', $objects->id) }}" class="btn btn-info btn-cons">
                    <i class="fa fa-pencil"></i> Sửa
                </a>
            @endIf
            <a href="{{ route('delivery_international_requests.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequest')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestCont')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestDetail')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Order', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryInternationalRequest(@json($objects), {mode: 'edit', scope: $scope});
            @include('delivery_international_requests.formJs');
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.isShow = 'show';
            $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('delivery_international_requests.update',$objects['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_international_requests.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

        })
    </script>
@endsection
