@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu đề nghị thanh toán CPVC khác: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Loại NCC</label>
                                <select class="form-control select2" ng-model="form.supplier_type" disabled>
                                    <option value="">Chọn Loại NCC</option>
                                    <option value="1">Tân Phát</option>
                                    <option value="2">NCC ngoài</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.supplier_type == 2">
                            <div class="form-group">
                                <label>NCC</label>
                                <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn NCC</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.supplier_type == 1">
                            <div class="form-group">
                                <label>Công ty</label>
                                <select class="form-control select2" ng-model="form.company_id" disabled>
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in form.companies" value="<% c.id %>" ng-selected="form.company_id == c.id">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Từ ngày</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control date" ng-model="form.from_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đến ngày</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control date" ng-model="form.to_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.supplier_type == 1">
                            <div class="form-group">
                                <label class="form-label">Phân loại lái xe</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-dynamic" ng-model="form.driver_type" disabled>
                                    <option value="">Chọn phân loại</option>
                                    <option ng-repeat="t in form.driver_types" ng-selected="form.driver_type == t.id" value="<% t.id %>">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.supplier_type == 1 && form.driver_type">
                            <div class="form-group">
                                <label>Lái xe</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-dynamic" ng-model="form.driver_id" disabled ng-if="form.driver_type == 1">
                                    <option value="">Chọn lái xe</option>
                                    <option ng-repeat="c in form.drivers" value="<% c.id %>" ng-selected="form.driver_id == c.id">
                                        <% c.name %>
                                    </option>
                                </select>
                                <select class="form-control select2-dynamic" ng-model="form.company_driver_id" disabled ng-if="form.driver_type == 2">
                                    <option value="">Chọn lái xe</option>
                                    <option ng-repeat="c in form.company_drivers" value="<% c.id %>" ng-selected="form.company_driver_id == c.id">
                                        <% c.name %>
                                    </option>
                                </select>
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
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 2">
                        <thead class="sticky-thead">
                            <tr>
                                <th>STT</th>
                                <th>
                                    <div class="border-checkbox-section" title="Cần thanh toán">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.approve_all">
                                            <label class="border-checkbox-label m-0" for="checkAll"></label>
                                        </div>
                                    </div>
                                </th>
                                <th>Chuyến xe</th>
                                <th>NCC vận chuyển</th>
                                <th>Xe</th>
                                <th>Lái xe</th>
                                <th>Ngày vận chuyển</th>
                                <th>Số Km</th>
                                <th>Cước</th>
                                <th>Thuế</th>
                                <th>Nội dung vận chuyển</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="form.details && form.details.length" ng-repeat="d in form.details" ng-class="{'disabled': !d.approved}">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.approved">
                                            <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td><% d.other_delivery_trip.name %></td>
                                <td><% d.vehicle_supplier %></td>
                                <td><% d.license_plate %></td>
                                <td><% d.driver_name %></td>
                                <td><% d.other_delivery_trip.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                                <td class="text-center"><% d.km | my_number %></td>
                                <td class="text-right"><% d.total_cost_transition | my_number %></td>
                                <td class="text-right"><% d.tax | my_number %></td>
                                <td><% d.other_delivery_trip.note %></td>
                            </tr>
                            <tr ng-if="!loading.search && form.details && form.details.length">
                                <th colspan="7" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% form.km | my_number %></b></th>
                                <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>
                                <th class="text-right"><b><% form.tax | my_number %></b></th>
                                <th></th>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 1">
                        <thead class="sticky-thead">
                            <tr>
                                <th>STT</th>
                                <th>
                                    <div class="border-checkbox-section" title="Cần thanh toán">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.approve_all">
                                            <label class="border-checkbox-label m-0" for="checkAll"></label>
                                        </div>
                                    </div>
                                </th>
                                <th>Ngày vận chuyển</th>
                                <th>Chuyến xe</th>
                                <th>Tuyến đường</th>
                                <th>Xe</th>
                                <th>Số Km</th>
                                <th>Cước</th>
                                <th>Chi phí lái xe</th>
                                <th>Hao mòn</th>
                                <th>Nội dung vận chuyển</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="d in form.details" ng-class="{'disabled': !d.approved}">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="v-align-middle text-center">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.approved">
                                            <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td><% d.other_delivery_trip.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                                <td><% d.other_delivery_trip.name %></td>
                                <td><% d.other_delivery_trip.start_point %> - <% d.other_delivery_trip.end_point %></td>
                                <td><% d.license_plate %></td>
                                <td class="text-center"><% d.km | my_number %></td>
                                <td class="text-right"><% d.total_cost_transition | my_number %></td>
                                <td class="text-right"><% d.driver_cost | my_number %></td>
                                <td class="text-right"><% d.depreciation | my_number %></td>
                                <td><% d.other_delivery_trip.note %></td>
                                <td><% d.note %></td>
                            </tr>
                            <tr ng-if="!loading.search && form.details && form.details.length">
                                <th colspan="6" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-center"><b><% form.km | my_number %></b></th>
                                <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>
                                <th class="text-right"><b><% form.driver_cost | my_number %></b></th>
                                <th class="text-right"><b><% form.depreciation | my_number %></b></th>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <a href="{{ route('otherDeliveryPaymentRequest.print', $object->id) }}" target="_blank" class="btn btn-info btn-cons">
            <i class="fa fa-print"></i> In
        </a>
        @if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-click="approve()" ng-disabled="loading.approve">
            <i class="fa fa-check" ng-if="!loading.approve"></i>
            <i class="fa fa-spinner fa-spin" ng-if="loading.approve"></i>
            Duyệt
        </button>
        @endIf
        <a href="{{ route('otherDeliveryPaymentRequest.forAccounting') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.common.OtherDeliveryPaymentRequestDetail')
@include('partials.classes.common.OtherDeliveryPaymentRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new OtherDeliveryPaymentRequest(@json($data), 'approve');
    $scope.loading = {};

    $scope.approve = function() {
        $scope.loading.approve = true;
        let data = $scope.form.approve_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('otherDeliveryPaymentRequest.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('otherDeliveryPaymentRequest.forAccounting') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
