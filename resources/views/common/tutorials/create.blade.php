@extends('layouts.app')
@section('title')
    Thêm mới hướng dẫn
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('tutorial.create') }}
@endsection
@section('content')
<div ng-controller="Tutorial">
    @include('common.tutorials.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Lưu
        </button>
        <a href="{{ route('tutorial.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    app.controller('Tutorial', function ($scope, $http) {
        $scope.loading = {};
        $scope.tutorial = {};
        $scope.submit = function() {
            $scope.loading.submit = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('tutorial.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.tutorial,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('tutorial.index') }}";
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
