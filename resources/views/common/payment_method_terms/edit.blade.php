@extends('layouts.app')

@section('css')
@endsection

@section('title')
    Sửa điều khoản thanh toán
@endsection

@section('content')
    <div ng-controller="Common">
        @include('common.payment_method_terms.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <a href="{{ route('paymentMethodTerms.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script>
        app.controller('Common', function($scope) {
            $scope.loading = {};
            $scope.form = @json($object);
            $scope.form.payment_methods = RULE_CONTRACT_PAYMENT_METHODS;
            $scope.submit = function() {
                $scope.loading.submit = true;
                let data = {...$scope.form};
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('paymentMethodTerms.update', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('paymentMethodTerms.index') }}";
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
