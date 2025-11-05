@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu đề nghị thanh toán CPVC theo nhân viên: {{ $data['code'] }}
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nhân viên</label>
                                <select class="form-control select2-dynamic" ng-model="form.employee_id" disabled>
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="t in form.employees" ng-selected="form.employee_id == t.id" value="<% t.id %>">
                                        <% t.department_code %> - <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Từ ngày</label>
                                <input class="form-control date" ng-model="form.from_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Đến ngày</label>
                                <input class="form-control date" ng-model="form.to_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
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
                <table class="table table-condensed table-bordered table-head-border">
                        <thead class="sticky-thead">
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">
                                    <div class="border-checkbox-section" title="Cần thanh toán">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.approve_all">
                                            <label class="border-checkbox-label m-0" for="checkAll"></label>
                                        </div>
                                    </div>
                                </th>
                                <th rowspan="2">Ngày</th>
                                <th rowspan="2">Phiếu</th>
                                <th rowspan="2">Hợp đồng</th>
                                <th rowspan="2">Khách hàng</th>
                                <th colspan="8">Chi tiết</th>
                                <th rowspan="2">Trạng thái</th>
                            </tr>
                            <tr>
                                <th>Chuyến</th>
                                <th>Lái xe</th>
                                <th>Tuyến đường</th>
                                <th>Phí kinh doanh</th>
                                <th>Phí công ty</th>
                                <th>Điều chỉnh phí kinh doanh</th>
                                <th>Điều chỉnh phí công ty</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="d in form.details">
                                <td rowspan="<% d.rowspan %>" class="text-center"><% $index + 1 %></td>
                                <td rowspan="<% d.rowspan %>" class="v-align-middle text-center">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.approved">
                                            <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td rowspan="<% d.rowspan %>"><% d.activity.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                                <td rowspan="<% d.rowspan %>"><% d.activity.code %></td>
                                <td rowspan="<% d.rowspan %>"><% d.contract.code %></td>
                                <td rowspan="<% d.rowspan %>"><% d.customer.fullname %></td>
                                <td colspan="8" class="p-0"></td>
                                <th rowspan="<% d.rowspan %>">
                                    <b class="text-secondary" ng-if="form.status != 1">Chưa duyệt</b>
                                    <b class="text-danger" ng-if="form.status == 1 && !d.approved">Không duyệt</b>
                                    <b class="text-success" ng-if="form.status == 1 && d.approved">Đã duyệt</b>
                                </th>
                            </tr>
                            <tr ng-repeat="td in d.trip_details">
                                <td><% td.trip.name %></td>
                                <td><% td.trip.driver_name %></td>
                                <td><% td.trip.road.name %></td>
                                <td class="text-right"><% td.payer_employee_amount | my_number %></td>
                                <td class="text-right"><% td.payer_company_amount | my_number %></td>
                                <td class="text-right"><% td.approved_payer_employee_amount | my_number %></td>
                                <td class="text-right"><% td.approved_payer_company_amount | my_number %></td>
                                <td><% td.note %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!loading.search && form.details && form.details.length">
                                <th colspan="9" class="text-center"><b>Tổng cộng</b></th>
                                <th class="text-right"><b><% form.payer_employee_amount | my_number %></b></th>
                                <th class="text-right"><b><% form.payer_company_amount | my_number %></b></th>
                                <th class="text-right"><b><% form.approved_payer_employee_amount | my_number %></b></th>
                                <th class="text-right"><b><% form.approved_payer_company_amount | my_number %></b></th>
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
        @if ($object->canApprove())
        <a href="{{ route('employeeDeliveryPayment.approveForm', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Duyệt
        </a>
        @endIf
        <a href="{{ route('employeeDeliveryPayment.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.EmployeeDeliveryPaymentDetailTrip')
@include('partials.classes.warehouse.EmployeeDeliveryPaymentDetail')
@include('partials.classes.warehouse.EmployeeDeliveryPayment')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.getFileName = getFileName;
    $scope.form = new EmployeeDeliveryPayment(@json($data), "{{ $object->status == 1 ? 'approve' : 'show' }}");
})
</script>
@endsection
