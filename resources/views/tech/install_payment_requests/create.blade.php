@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tạo đề nghị thanh toán chi phí lắp đặt
@endsection

@section('content')
<div ng-controller="Tech">
    @include('tech.install_payment_requests.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.tech.InstallPaymentRequest')
<script>
app.controller('Tech', function($scope, $http, $sce) {

    $scope.form = new InstallPaymentRequest({});
	console.log($scope.form)

	@include('tech.install_payment_requests.formJs')

	$scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('InstallPaymentRequest.store') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('InstallPaymentRequest.index') }}";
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

	$scope.chooseSummary = function(id) {
		sendRequest({
			type: 'GET',
			url: "/admin/tech/install_summaries/" + id + "/getDataForPaymentRequest",
			success: function(response) {
				if (response.success) {
					$scope.form.useSummary(response.data);
					$scope.searchInstallSummary.close();
				} else toastr.warning(response.message);
			},
		}, $scope);
	};

	$scope.searchInstallSummary = new BaseSearchModal({
		title: "Tổng hợp lắp đặt",
		ajax: {
			url: "{!! route('InstallSummary.searchData') !!}",
			data: function (d, context) {
				DatatableSearchModal.mergeSearch(d, context);
				d.type = 'payment_request';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã"},
			{data: 'install_plans', title: "Lịch"},
			{data: 'contract_code', title: "Hợp đồng"},
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã"},
			{data: 'plan', search_type: "text", placeholder: "Lịch"},
			{data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
		]
	}, function(obj) {
		$scope.chooseSummary(obj.id);
	})

	if (getParam('install_summary_id')) {
		$scope.chooseSummary(getParam('install_summary_id'));
	}

})
</script>
@endsection
