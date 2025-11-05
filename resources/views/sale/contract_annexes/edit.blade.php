@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    @if ($object->type == \App\Contract::HOP_DONG)
        Chỉnh sửa phụ lục hợp đồng giảm - {{ $object->code }}
    @else
        Chỉnh sửa phụ lục đơn hàng giảm - {{ $object->code }}
    @endif
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.contract_annexes.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.sale.ContractAnnex')
<script>
    app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
		$scope.form = new ContractAnnex(@json($object), {scope: $scope});
        @include('sale.contract_annexes.formJs')

        $scope.submit = function(status) {
			$scope.loading.submit = true;
			let data = $scope.form.submit_data;
			data.status = status;
			$.ajax({
				url: "{{ route('ContractAnnex.update', $object->id) }}",
				type: 'POST',
				data: data,
				success: function(response) {
					if (response.success) {
                        @if ($object->type == \App\Contract::HOP_DONG)
						window.location.href = "{{ route('ContractAnnex.index') }}";
                        @else
                            window.location.href = "{{ route('ContractAnnex.index') }}?type_contract=sale_order";
                        @endif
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
