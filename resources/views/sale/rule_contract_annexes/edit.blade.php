@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
Chỉnh sửa phụ lục hợp đồng - {{ $object['code'] }}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.rule_contract_annexes.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.sale.RuleContractAnnex')
<script>
    let role_by_company_current = true;
    app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
		$scope.form = new RuleContractAnnex(@json($object), {scope: $scope});
        @include('sale.rule_contract_annexes.formJs')
        console.log($scope.form);
        $scope.submit = function(status) {
			$scope.loading.submit = true;
			let data = $scope.form.submit_data;
			data.status = status;
			$.ajax({
				url: "{{ route('RuleContractAnnex.update', $object['id']) }}",
				type: 'POST',
                data: JSON.stringify(data),
                contentType: "application/json; charset=utf-8",
                dataType: "json",
				success: function(response) {
					if (response.success) {
						window.location.href = "{{ route('RuleContractAnnex.index') }}";
						toastr.success(response.message);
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
    });
</script>
@endsection
