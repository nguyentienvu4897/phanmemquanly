@extends('layouts.app')

@section('css')
<style>
	.form-control:not(textarea) {
		height: calc(2rem + 2px)!important;
	}
</style>
@endsection

@section('title')
	Thêm mới khách hàng
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('createCustomer') }}
@endsection

@section('content')
<div ng-controller="CreateCustomerForm">
	@include('partials.customers.customerForm')
</div>
@include('partials.sale.createCustomerGroup')

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
<script>
    app.controller('CreateCustomerForm', function ($scope, $http) {
		$scope.customer = new Customer({
			_token: CSRF_TOKEN,
			customer_type: 2,
			deputies: [{name: "", role: ""}],
			groups: [],
			nation_id: VN_ID
        });
        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
		$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());
        $scope.type_calculate_interests = @json(\App\Model\Sale\Customer::type_calculate_for_select());

        $scope.provinces = {};
        $scope.districts = {};
        $scope.wards = {};
		$scope.hamlets = {};
		$scope.data_loading = {};
        $scope.employees = EMPLOYEES;
		$scope.submit = function(is_continue = false) {
			var url = "{{ route('customerStore') }}";
			$scope.loading = true;
			$.post(url, $scope.customer.submit_data, function(response) {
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
				$scope.loading = false;
				$scope.$apply();
			});
		}

		@include('partials.modals.js.locationJs')

		@include('partials.modals.js.DeliveryPlace')

		@include('partials.customers.createHamletModal.js')

		@include('partials.customers.customerFormJs')

		$scope.getProvinces($scope.customer.nation_id, $scope.customer);
    })
</script>

@endsection
