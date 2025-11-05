@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Hợp đồng nguyên tắc mua hàng trong nước {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.rule_inland_buy_contracts.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('ruleInlandBuyContract.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.RuleInlandBuyContractProduct')
@include('partials.classes.order.RuleInlandBuyContract')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new RuleInlandBuyContract(@json($object), $scope);
    $scope.loading = {};

    @include('orders.rule_inland_buy_contracts.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('ruleInlandBuyContract.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('ruleInlandBuyContract.index') }}?type=all";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('ruleInlandBuyContract.deleteFile', $object->id) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }
        })
    }
})
</script>
@endsection
