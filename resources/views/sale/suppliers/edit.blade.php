@extends('layouts.app')

@section('css')
<style>
	.form-control:not(textarea) {
		height: calc(2rem + 2px)!important;
	}
</style>
@endsection

@section('title')
	Sửa nhà cung cấp
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('editSupplier') }}
@endsection

@section('content')

<div ng-controller="EditSupplierForm">
	@include('partials.suppliers.supplierForm')
</div>
@include('partials.sale.createCustomerGroup')

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.Supplier')
<script>
    app.controller('EditSupplierForm', function ($scope, $http) {
		let supplier = @json($supplier);
		$scope.supplier = new Supplier(supplier);
		$scope.supplier._token = CSRF_TOKEN;

		if ($scope.supplier && $scope.supplier.contacts) {
			$scope.supplier.contacts.forEach(function(contact) {
				if (contact.phones) contact.phones = contact.phones.split(", ");
			});
		}

		if ($scope.supplier && $scope.supplier.groups) {
			$scope.supplier.groups = $scope.supplier.groups.map(group => group.id.toString());
		}

		$scope.customers = [];
		$scope.customer = {};
        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
		$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

        $scope.provinces = {
			[$scope.supplier.nation_id]: @json($provinces)
		};
        $scope.districts = {
			[$scope.supplier.province_id]: @json($districts)
		};
        $scope.wards = {
			[$scope.supplier.district_id]: @json($wards)
		};
		$scope.hamlets = {
			[$scope.supplier.ward_id]: @json($hamlets)
		};
		$scope.data_loading = {};

		$scope.submit = function() {
			var url = "{{ route('suppliers.update', $supplier->id) }}";
			$scope.loading = true;
			$.ajax({
				url: url,
				type: 'PUT',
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
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading = false;
					$scope.$apply();
				}
			});
		}

		$scope.chooseCustomer = function() {}

		angular.element(document).ready(function () {
			$('.date-model').each(function() {
				if (this.dataset.model) {
					var path = this.dataset.model.split(".");
					if (path.length > 1) {
						var object = $scope.supplier;
						for (var i = 0; i < path.length - 1; i++) {
							object = object[path[i]];
						}
						object[path[path.length - 1]] = object[path[path.length - 1]];
						this.value = formatDate(object[path[path.length - 1]], "YYYY-MM-DD", "DD/MM/YYYY");
					} else {
						$scope.supplier[this.dataset.model] = $scope.supplier[this.dataset.model];
						this.value = formatDate($scope.supplier[this.dataset.model], "YYYY-MM-DD", "DD/MM/YYYY");
					}
				}
			})
		});

		function formatDate(date, from, to) {
			if (!date) return null;
			return moment(date, from).format(to);
		}

		@include('partials.modals.js.locationJs')
		@include('partials.suppliers.createHamletModal.js')
		@include('partials.suppliers.supplierFormJs')
    })
</script>
@endsection
