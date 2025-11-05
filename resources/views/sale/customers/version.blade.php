@extends('layouts.app')

@section('css')
    <style>
        .form-control {
            height: calc(2rem + 2px)!important;
        }
    </style>
@endsection

@section('title')
    Chi tiết phiên bản thông tin khách hàng
@endsection

@section('content')

<div ng-controller="VersionCustomer" id="version-customer">
	@include('partials.customers.customerForm')
</div>
<div class="text-right">
    <a href="{{ route('customerIndex') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại danh sách
    </a>
</div>

@endsection

@section('script')
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
<script>
    app.controller('VersionCustomer', function ($scope, $http) {
		let customer = @json($customer);
		$scope.customer = new Customer(customer);
		if ($scope.customer && $scope.customer.contacts) {
			$scope.customer.contacts.forEach(function(contact) {
				if (contact.phones) contact.phones = contact.phones.split(", ");
			});
		}

        if ($scope.customer && $scope.customer.customer_groups) {
			$scope.customer.groups = $scope.customer.customer_groups.map(group => group.id.toString());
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
    })
</script>

<script>
    $(document).ready(function () {
        $('input, select, textarea').prop('disabled', true);
        $('#version-customer .btn').hide();
    });
</script>
@endsection
