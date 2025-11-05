@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Sửa mã khuyến mại {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.combo_campaigns.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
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
<script>
app.controller('Sale', function($scope, $http, $location) {
    $scope.loading = {};
    let data = @json($data);
    $scope.form = new ComboCampaign(data);

    const urlParams = new URLSearchParams(window.location.search);

    $scope.submit = function(approved = 0) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $.ajax({
            type: 'POST',
            url: "{{ route('comboCampaign.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('comboCampaign.index') }}";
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
    @include('sale.combo_campaigns.formJs')
})
</script>
@endsection
