@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
Chỉnh sửa phụ lục hợp đồng - {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.contract_term_annexes.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.sale.ContractTermAnnex')
<script>
    app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
		$scope.form = new ContractTermAnnex(@json($object), {scope: $scope});
        @include('sale.contract_term_annexes.formJs')

        $scope.submit = function(status) {
			$scope.loading.submit = true;
			let data = $scope.form.submit_data;
			data.append('status', status);
			$.ajax({
				url: "{{ route('ContractTermAnnex.update', $object->id) }}",
				type: 'POST',
				data: data,
				processData: false,
            	contentType: false,
				success: function(response) {
					if (response.success) {
						window.location.href = "{{ route('ContractTermAnnex.index') }}";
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
