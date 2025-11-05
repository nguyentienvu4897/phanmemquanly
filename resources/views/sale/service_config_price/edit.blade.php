@extends('layouts.app')

@section('css')
@endsection

@section('content')
<div ng-controller="ServiceConfigPrice">

    <div class="row">
        <div class="col-md-3">

        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Cập nhật nhanh giá dịch vụ</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-2">

                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Hệ số giá bán dịch vụ</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" ng-model="form.coefficient_cost_price_service"
                                       only-number decimal-upto="2"
                                     >
                                <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.coefficient_cost_price_service[0] %>
                                </strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Định mức đàm phán giá (%)</label>
                                <input class="form-control"   only-number ng-model="form.sale_max_percent">
                                <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.sale_max_percent[0] %>
                                </strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-2">

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">

        </div>
    </div>

    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('home') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script>
app.controller('ServiceConfigPrice', function($scope) {
    $scope.loading = {};
    $scope.form = @json($config);

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form;
        $.ajax({
            type: 'PUT',
            url: "{{ route('service_config_price.update') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    location.reload();
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
