@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa thông báo đặt hàng
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết thông báo</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Nội dung</label>
                                <span class="text-danger">(*)</span>
                                <textarea ng-model="notification.details" ck-editor></textarea>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.details">
                                    <strong><% errors.details[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngày tạo: <% notification.created_at | date:'dd/MM/yyyy' %></label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Người tạo: <% notification.employee_create.info.fullname %></label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Đặt cho thương hiệu</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="notification.brand_id" disabled>
                                    <option value="">Chọn thương hiệu</option>
                                    <option ng-repeat="m in brands" ng-value="m.id" ng-selected="notification.brand_id == m.id"><% m.name %></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hãng sản xuất</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="notification.manufacture_id" disabled>
                                    <option value="">Chọn hãng sản xuất</option>
                                    <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="notification.manufacture_id == m.id"><% m.name %></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Thời hạn</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text" ng-model="notification.expired_date">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.expired_date">
                                    <strong><% errors.expired_date[0] %></strong>
                                </span>
                            </div>
                            @if (isset($object) && $object->canEdit())
                                <div class="form-group">
                                    <label class="form-label">Chuyển đổi người tạo</label>
                                    <select class="form-control select2-dynamic" ng-model="change_created_by">
                                        <option value="">Nhân viên</option>
                                        <option ng-repeat="e in employees" ng-value="e.id"><% e.name %></option>
                                    </select>
                                </div>
                            @endif
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox"
                                            id="need_notification" ng-model="notification.need_notification">
                                        <label class="border-checkbox-label m-0" for="need_notification">Thông báo đến toàn công ty</label>
                                    </div>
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
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="/" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.OrderNotification2')
<script>
app.controller('Order', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.notification = new OrderNotification2(@json($object));
    $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
    $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
    $scope.employees = EMPLOYEES;
    $scope.change_created_by = '';

    $scope.submit = function() {
        $scope.loading.submit = true;
        $.ajax({
            url: "{{ route('inlandOrderNotificationNew.update', $object->id) }}",
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                ...$scope.notification.submit_data,
                change_created_by: $scope.change_created_by
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderNotificationNew.index') }}"+'?type='+$scope.notification.type+'&_type=all';
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        })
    }
})
</script>
@endsection
