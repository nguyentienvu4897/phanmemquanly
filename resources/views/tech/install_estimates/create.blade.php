@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tạo dự toán chi phí lắp đặt
@endsection

@section('content')
<div ng-controller="Tech">
    @include('tech.install_estimates.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.tech.InstallEstimate')
<script>
app.controller('Tech', function($scope, $http, $sce) {

    $scope.form = new InstallEstimate({});

	@include('tech.install_estimates.formJs')

	$scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('InstallEstimate.store') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('InstallEstimate.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

	$scope.chooseContract = function(id) {
		sendRequest({
			type: 'GET',
			url: "/admin/contracts/" + id + "/getDataForInstallEstimate",
			success: function(response) {
				if (response.success) {
					$scope.form.useContract(response.data);
					$scope.searchContract.close();
				} else toastr.warning(response.message);
			},
		}, $scope);
	};

	$scope.searchContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{!! route('contract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'install_estimate';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
            {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseContract(obj.id);
    })

	if (getParam('contract_id')) {
		$scope.chooseContract(getParam('contract_id'));
	}

})
</script>
@endsection
