@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa hướng dẫn
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.posts.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('post.index') }}" class="btn btn-danger btn-cons">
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

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = {...$scope.form};
        data.attach = null;
        data.image = null;
        data = jsonToFormData(data);
        let image = $('#img-chooser').get(0).files[0];
        if (image) data.append('image', image);
        let attach = $('#attach').get(0).files[0];
        if (attach) data.append('attach', attach);
        $.ajax({
            type: 'POST',
            url: "{{ route('post.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('post.index') }}";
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
})
</script>
@endsection
