@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tạo phiếu tính giá
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.price_calculates.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.order.PriceCalculate')
<script>
app.controller('Order', function($scope, $http, $sce) {

    $scope.form = new PriceCalculate({});

	@include('orders.price_calculates.formJs')

	$scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('PriceCalculate.store') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('PriceCalculate.index') }}";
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

	$scope.chooseRequest = function(id) {
		sendRequest({
			type: 'GET',
			url: "/admin/orders/price_calculate_requests/" + id + "/getDataForPriceCalculate",
			success: function(response) {
				if (response.success) {
					$scope.form.useRequest(response.data);
					$scope.searchPriceCalculateRequest.close();
				} else toastr.warning(response.message);
			},
		}, $scope);
	};

	$scope.searchPriceCalculateRequest = new BaseSearchModal({
		title: "Phiếu yêu cầu tính giá",
		ajax: {
			url: "{!! route('PriceCalculateRequest.searchData') !!}",
			data: function (d, context) {
				DatatableSearchModal.mergeSearch(d, context);
				d.type = 'calculate';
			}
		},
		language: i18nDataTable,
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'code', title: "Mã phiếu"},
			{data: 'created_by', title: "Người tạo"},
			{data: 'created_at', title: "Ngày tạo"},
		],
		search_columns: [
			{data: 'code', search_type: "text", placeholder: "Mã phiếu"},
			{
				data: 'created_by', search_type: "select", placeholder: "Người tạo",
				column_data: EMPLOYEES
			},
		]
	}, function(obj) {
		$scope.chooseRequest(obj.id);
	})

	if (getParam('price_calculate_request_id')) {
		$scope.chooseRequest(getParam('price_calculate_request_id'));
	}

})
</script>
@endsection
