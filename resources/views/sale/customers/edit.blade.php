@extends('layouts.app')

@section('css')
<style>
	.form-control:not(textarea) {
		height: calc(2rem + 2px)!important;
	}
</style>
@endsection

@section('title')
	Sửa khách hàng
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('editCustomer') }}
@endsection

@section('content')

<div ng-controller="EditCustomerForm">
	@include('partials.customers.customerForm')
</div>
@include('partials.sale.createCustomerGroup')

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
<script>
    app.controller('EditCustomerForm', function ($scope, $http) {
        $scope.type_calculate_interests = @json(\App\Model\Sale\Customer::type_calculate_for_select());
		let customer = @json($customer);
		$scope.customer = new Customer(customer);
		$scope.customer._token = CSRF_TOKEN;
        $scope.edit = true;
		if ($scope.customer && $scope.customer.contacts) {
			$scope.customer.contacts.forEach(function(contact) {
				if (contact.phones) contact.phones = contact.phones.split(", ");
			});
		}

		if ($scope.customer && $scope.customer.customer_groups) {
			$scope.customer.groups = $scope.customer.customer_groups.map(group => group.id.toString());
		}

		if ($scope.customer && $scope.customer.customer_vehicle_manufacts) {
			$scope.customer.vehicle_manufacts = $scope.customer.customer_vehicle_manufacts.map(group => group.id.toString());
		}

        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
		$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

        $scope.provinces = {
			[$scope.customer.nation_id]: @json($provinces)
		};
        $scope.districts = {
			[$scope.customer.province_id]: @json($districts)
		};
        $scope.wards = {
			[$scope.customer.district_id]: @json($wards)
		};
		$scope.hamlets = {
			[$scope.customer.ward_id]: @json($hamlets)
		};
		$scope.data_loading = {};
        $scope.employees = EMPLOYEES;
		$scope.submit = function(is_continue = false) {
			var url = "{{ route('customerUpdate', $customer->id) }}";

			$scope.loading = true;
			$.ajax({
				url: url,
				type: 'PUT',
				data: $scope.customer.submit_data,
				success: function(response) {
					if (response.success) {
						if (is_continue) {
							window.location.href = "{{ route('customerCreate') }}";
						} else {
							window.location.href = "{{ route('customerIndex') }}";
						}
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

		angular.element(document).ready(function () {
			$('.date-model').each(function() {
				if (this.dataset.model) {
					var path = this.dataset.model.split(".");
					if (path.length > 1) {
						var object = $scope;
						for (var i = 0; i < path.length - 1; i++) {
							object = object[path[i]];
						}
						object[path[path.length - 1]] = object[path[path.length - 1]];
						this.value = formatDate(object[path[path.length - 1]], "YYYY-MM-DD", "DD/MM/YYYY");
					} else {
						$scope[this.dataset.model] = $scope[this.dataset.model];
						this.value = formatDate($scope[this.dataset.model], "YYYY-MM-DD", "DD/MM/YYYY");
					}
				}
			})
		});

		function formatDate(date, from, to) {
			if (!date) return null;
			return moment(date, from).format(to);
		}

		@include('partials.modals.js.locationJs')
		@include('partials.modals.js.DeliveryPlace')
		@include('partials.customers.createHamletModal.js')
		@include('partials.customers.customerFormJs')
    })
</script>

@endsection
