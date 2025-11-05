@extends('layouts.app')

@section('css')
    <style>
        .form-control {
            height: calc(2rem + 2px)!important;
        }
    </style>
@endsection

@section('title')
    Chi tiết phiên bản thông tin nhà cung cấp
@endsection

@section('content')

<div ng-controller="VersionSupplier" id="version-supplier">
	@include('partials.suppliers.supplierForm')
</div>
<div class="text-right">
    <a href="{{ route('suppliers.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại danh sách
    </a>
</div>

@endsection

@section('script')
@include('partials.classes.sale.Supplier')
<script>
    app.controller('VersionSupplier', function ($scope, $http) {
		let supplier = @json($supplier);
		$scope.supplier = new Supplier(supplier);
		if ($scope.supplier && $scope.supplier.contacts) {
			$scope.supplier.contacts.forEach(function(contact) {
				if (contact.phones) contact.phones = contact.phones.split(", ");
			});
		}

        if ($scope.supplier && $scope.supplier.groups) {
			$scope.supplier.groups = $scope.supplier.groups.map(group => group.id.toString());
		}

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
    })
</script>
<script>
    $(document).ready(function () {
        $('input, select, textarea').prop('disabled', true);
        $('#version-supplier .btn').hide();
    });
</script>
@endsection
