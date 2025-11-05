@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu đề nghị thanh toán CPVC: {{ $data['code'] }}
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
                    <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 2">
                        <thead class="sticky-thead">
                        <tr>
                            <th  rowspan="2">STT</th>
                            <th rowspan="2">
                                <div class="border-checkbox-section" title="Cần thanh toán">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.approve_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th rowspan="2">Ngày vận chuyển</th>
                            <th rowspan="2">Tuyến đường</th>
                            <th rowspan="2">Xe</th>
                            <th rowspan="2">Lái xe</th>
                            <th rowspan="2">Khách hàng</th>
                            <th rowspan="2">Phiếu</th>
                            <th rowspan="2">NVKD</th>
                            <th rowspan="2">Tải trọng</th>
                            <th rowspan="2">Số Km</th>
                            <th rowspan="2">Km phụ trội</th>
                            <th colspan="3">Cước</th>
                            <th rowspan="2">Thuế</th>
                            <th rowspan="2">Cước sau thuế</th>
                        </tr>
                        <tr>
                            <th>Chính</th>
                            <th>Phụ trội</th>
                            <th>Tổng</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-if="form.details && form.details.length" ng-repeat-start="d in form.details" ng-class="{'disabled': !d.approved}">
                            <td rowspan="<% d.rowspan %>" class="text-center"><% $index + 1 %></td>
                            <td rowspan="<% d.rowspan %>" class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.approved">
                                        <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td rowspan="<% d.rowspan %>"><% d.transition_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td rowspan="<% d.rowspan %>"><% d.delivery_trip.road.name %></td>
                            <td rowspan="<% d.rowspan %>"><% d.license_plate %></td>
                            <td rowspan="<% d.rowspan %>"><% d.driver_name %></td>
                            <td colspan="3" class="p-0 border-none"></td>
                            <td rowspan="<% d.rowspan %>"><% d.delivery_trip.vehicle.payload.name %></td>
                            <td rowspan="<% d.rowspan %>" class="text-center"><% d.total_km_actual | my_number %></td>

                            <td rowspan="<% d.rowspan %>" style="color: red; font-weight: bold" ng-if="d.delivery_trip.km_additional" class="text-center"><% d.delivery_trip.km_additional | my_number%></td>
                            <td rowspan="<% d.rowspan %>"  ng-if="! d.delivery_trip.km_additional" class="text-center"><% d.delivery_trip.km_additional | my_number%></td>

                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.delivery_recipe | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right" style="color: red; font-weight: bold" ng-if="d.delivery_trip.price_additional"><% d.delivery_trip.price_additional | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right" ng-if="! d.delivery_trip.price_additional"><% d.delivery_trip.price_additional | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.total_cost_transition | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.tax | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.cost_after_tax | my_number %></td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="a in d.activities" ng-class="{'disabled': !d.approved}">
                            <td><% a.activity.code %></td>
                            <td><% a.activity.customer.fullname %></td>
                            <td><% a.requester %></td>
                        </tr>
                        <tr ng-repeat-end ng-if="form.details && form.details.length"></tr>
                        <tr ng-if="!loading.search && form.details && form.details.length">
                            <th colspan="10" class="text-center"><b>Tổng cộng</b></th>
                            <th class="text-center"><b><% form.total_km_actual | my_number %></b></th>

                            <th class="text-center"><b><% form.total_additional_km_actual | my_number %></b></th>
                            <th class="text-center"><b><% form.total_delivery_recipe | my_number %></b></th>
                            <th class="text-center"><b><% form.total_price_additional | my_number %></b></th>
                            <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>

                            <th class="text-right"><b><% form.tax | my_number %></b></th>
                            <th class="text-right"><b><% form.cost_after_tax | my_number %></b></th>
                        </tr>
                        </tbody>
                    </table>
                    <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 1">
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
                            <th rowspan="2">Ngày vận chuyển</th>
                            <th rowspan="2">Chuyến xe</th>
                            <th rowspan="2">Tuyến đường</th>
                            <th rowspan="2">Xe</th>
                            <th rowspan="2">Số Km</th>
                            <th rowspan="2">Km phụ trội</th>
                            <th colspan="3">Cước</th>
                            <th rowspan="2">Chi phí lái xe</th>
                            <th rowspan="2">Hao mòn</th>
                            <th colspan="3">Thông tin chuyến</th>
                            <th rowspan="2">Ghi chú</th>
                        </tr>
                        <tr>
                            <th>Chính</th>
                            <th>Phụ trội</th>
                            <th>Tổng</th>

                            <th>Phiếu</th>
                            <th>Khách hàng</th>
                            <th>Kinh doanh</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat-start="d in form.details" ng-class="{'disabled': !d.approved}">
                            <td rowspan="<% d.rowspan %>" class="text-center"><% $index + 1 %></td>
                            <td rowspan="<% d.rowspan %>" class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.approved">
                                        <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td rowspan="<% d.rowspan %>"><% d.transition_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td rowspan="<% d.rowspan %>"><% d.delivery_trip.name %></td>
                            <td rowspan="<% d.rowspan %>"><% d.delivery_trip.road.name %></td>
                            <td rowspan="<% d.rowspan %>"><% d.license_plate %></td>
                            <td rowspan="<% d.rowspan %>" class="text-center"><% d.total_km_actual | my_number %></td>

                            <td rowspan="<% d.rowspan %>" style="color: red; font-weight: bold" ng-if="d.delivery_trip.km_additional" class="text-center"><% d.delivery_trip.km_additional | my_number%></td>
                            <td rowspan="<% d.rowspan %>"  ng-if="! d.delivery_trip.km_additional" class="text-center"><% d.delivery_trip.km_additional | my_number%></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.delivery_recipe | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right" style="color: red; font-weight: bold" ng-if="d.delivery_trip.price_additional"><% d.delivery_trip.price_additional | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right" ng-if="! d.delivery_trip.price_additional"><% d.delivery_trip.price_additional | my_number %></td>

                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.total_cost_transition | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.driver_cost | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.depreciation | my_number %></td>
                            <td colspan="3" class="p-0"></td>
                            <td rowspan="<% d.rowspan %>"><% d.note %></td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="a in d.activities" ng-class="{'disabled': !d.approved}">
                            <td><% a.activity.code %></td>
                            <td><% a.activity.customer.fullname %></td>
                            <td><% a.requester %></td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat-end></tr>
                        <tr ng-if="!loading.search && form.details && form.details.length">
                            <th colspan="6" class="text-center"><b>Tổng cộng</b></th>
                            <th class="text-center"><b><% form.total_km_actual | my_number %></b></th>
                            <th class="text-center"><b><% form.total_additional_km_actual | my_number %></b></th>

                            <th class="text-center"><b><% form.total_delivery_recipe | my_number %></b></th>
                            <th class="text-center"><b><% form.total_price_additional | my_number %></b></th>
                            <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>
                            <th class="text-right"><b><% form.driver_cost | my_number %></b></th>
                            <th class="text-right"><b><% form.depreciation | my_number %></b></th>
                            <td colspan="4"></td>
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
        <a href="{{ route('deliveryPaymentRequest.approveForm', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Duyệt
        </a>

            <a href="#" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-times"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                 Không duyệt
            </a>

        @endIf


        <a href="{{ route('deliveryPaymentRequest.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.DeliveryPaymentRequestDetailActivity')
@include('partials.classes.warehouse.DeliveryPaymentRequestDetail')
@include('partials.classes.warehouse.DeliveryPaymentRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.getFileName = getFileName;
    $scope.form = new DeliveryPaymentRequest(@json($data), "{{ $object->status == 1 ? 'approve' : 'show' }}");

    $scope.reject = function () {
        $scope.loading = true;

        var url = "{{ route('deliveryPaymentRequest.reject', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            success: function (response) {
                if (response.success) {
                    window.location.href = "{{ route('deliveryPaymentRequest.index') }}";
                    toastr.success(response.message);
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function (err) {
                toastr.error('Đã có lỗi xảy ra!');
            },
            complete: function () {
                $scope.loading = false;
                $scope.$apply();
            }
        });
    }
})
</script>
@endsection
