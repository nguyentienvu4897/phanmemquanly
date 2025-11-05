@extends('layouts.app')

@section('css')
<style>
	.form-control:not(textarea) {
		height: calc(2rem + 2px)!important;
	}
</style>
@endsection

@section('title')
	Thêm mới nhà cung cấp
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('createSupplier') }}
@endsection

@section('content')
<div ng-controller="CreateSupplierForm">
	@include('partials.suppliers.supplierForm')
</div>
@include('partials.sale.createCustomerGroup')

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.Supplier')
<script>
    app.controller('CreateSupplierForm', function ($scope, $http) {
		$scope.supplier = new Supplier({
			_token: CSRF_TOKEN,
			type: 2,
			deputies: [{name: "", role: ""}],
			groups: [],
        });

        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
		$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

        $scope.provinces = {};
        $scope.districts = {};
        $scope.wards = {};
		$scope.hamlets = {};
		$scope.data_loading = {};
		$scope.can_choose_customer = true;
		$scope.customer = {};

		$scope.submit = function() {
			var url = "{{ route('suppliers.store') }}";
			$scope.loading = true;
			$.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.supplier.submit_data,
                success: function(response) {
					if (response.success) {
						window.location.href = "{{ route('suppliers.index') }}";
						toastr.success(response.message);
					} else {
						$scope.errors = response.errors;
						toastr.warning(response.message);
					}
				},
				error: function(e) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading = false;
					$scope.$applyAsync();
				}
            });
		}

		$scope.chooseCustomer = function() {
			if (!$scope.customer.id) return;
			$scope.data_loading.customer = true;
			$.ajax({
                type: 'GET',
                url: "/admin/customers/" + $scope.customer.id + "/getDataForSupplier",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
					if (response.success) {
						let extra = response.extra;
						$scope.supplier.setDataFromCustomer(response.data);
						$scope.provinces[$scope.supplier.nation_id] = extra.provinces;
						$scope.districts[$scope.supplier.province_id] = extra.districts;
						$scope.wards[$scope.supplier.district_id] = extra.wards;
						$scope.hamlets[$scope.supplier.ward_id] = extra.hamlets;
						$('[name="customer_group_id[]"]').val($scope.supplier.groups).trigger('change');
					} else {
						toastr.warning(response.message);
					}
				},
				error: function(e) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.data_loading.customer = false;
					$scope.$applyAsync();
				}
            });
		}

		@include('partials.modals.js.locationJs')

		@include('partials.suppliers.createHamletModal.js')

		@include('partials.suppliers.supplierFormJs')

		$scope.getProvinces($scope.supplier.nation_id, $scope.supplier);
    })
</script>
@endsection
