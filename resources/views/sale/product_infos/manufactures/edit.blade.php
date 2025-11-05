@extends('layouts.app')
@section('title')
    Chỉnh sửa Hãng sản xuất
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editManufac') }}
@endsection
@section('content')
@include('catalogs.manufactures.form')
@endsection

@section('script')
@include('partials.classes.sale.Manufacture')
<script>
app.controller('Sale', function($scope, $http, $location, $sce) {
    $scope.form = new Manufacture(@json($object), {});
    @include('catalogs.manufactures.formJs')

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('pi-manufactures.update', $object->id) }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('pi-manufactures.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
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
