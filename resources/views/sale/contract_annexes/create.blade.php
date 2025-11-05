@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    @if($type_contract == 'contract')
        Phụ lục hợp đồng giảm
    @else
        Phụ lục đơn hàng giảm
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

            $scope.form = new ContractAnnex({}, {mode: 'edit', scope: $scope});

            @include('sale.contract_annexes.formJs')

            $scope.chooseContract = function(contract_id) {
                sendRequest({
                    type: "GET",
                    url: "/admin/contracts/" + contract_id + "/getDataForAnnex",
                    success: function(response) {
                        if (response.success) {
                            $scope.form.contract = response.data;
                        } else toastr.warning(response.message);
                    }
                }, $scope)
            }

            $scope.searchContract = new BaseSearchModal({
                title: "Hợp đồng",
                ajax: {
                    url: "{!! route('contract.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = "{{ $type_contract == 'contract' ? 'can_annex' : 'sale_order_annex'}}";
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
                ],
                in_modal: true
            }, function(obj) {
                $scope.chooseContract(obj.id);
            })

            if (getParam('contract_id')) {
                $scope.chooseContract(getParam('contract_id'));
            }

			$scope.submit = function(status) {
				$scope.loading.submit = true;
				let data = $scope.form.submit_data;
				data.status = status;
				$.ajax({
					url: "{{ route('ContractAnnex.store') }}",
					type: 'POST',
					data: data,
					success: function(response) {
						if (response.success) {
							window.location.href = "{{ route('ContractAnnex.index') }}?type_contract={{$type_contract}}";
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
