@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Sửa chương trình {{ $object->name }}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.new_combo_categories.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <a href="{{ route('comboCampaign.index') }}" class="btn btn-danger btn-cons">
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
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ComboCampaignPromotion')
@include('partials.classes.sale.ComboCampaignCheckpointGroupOptionProduct')
@include('partials.classes.sale.ComboCampaignCheckpointGroupOption')
@include('partials.classes.sale.ComboCampaignCheckpointGroup')
@include('partials.classes.sale.ComboCampaignCheckpoint')
@include('partials.classes.sale.ComboCampaignProduct')
@include('partials.classes.sale.ComboCampaign')
@include('partials.classes.sale.ComboCategory')
<script>
app.controller('Sale', function($scope, $http, $location) {
    $scope.loading = {};
    let data = @json($data);
    console.log(data);
    data.companies = data.companies.map(val => val.id);
    data.departments = data.departments.map(val => val.id);
    data.customer_groups = data.customer_groups.map(val => val.id);
    $scope.form = new ComboCategory(data);

    const urlParams = new URLSearchParams(window.location.search);

    $scope.submit = function(approved = 0) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        console.log(data);
        data.approved = approved;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('newComboCategory.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('newComboCategory.index') }}";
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

    @include('partials.modals.js.searchProductJs')
    @include('sale.new_combo_categories.formJs')
})
</script>
@endsection
