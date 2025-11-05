@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
    </style>
@endsection
@section('title')
    Phụ lục hợp đồng bổ sung
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.service_contract_addition_annexes.form')
</div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ServiceContractAdditionAnnex')
    <script>
        app.controller('Sale', function ($scope, $http, $sce, $rootScope) {

            $scope.form = new ServiceContractAdditionAnnex({}, {mode: 'edit', scope: $scope});

            @include('sale.service_contract_addition_annexes.formJs')

            $scope.chooseContract = function(contract_id) {
                sendRequest({
                    type: "GET",
                    url: "/admin/sale/service_contracts/" + contract_id + "/getDataForAdditionAnnex",
                    success: function(response) {
                        if (response.success) {
                            $scope.form.parent_contract = response.data;
                        } else toastr.warning(response.message);
                    }
                }, $scope)
            }

            $scope.searchContract = new BaseSearchModal({
                title: "Hợp đồng",
                ajax: {
                    url: "{!! route('serviceContract.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'can_addition_annex';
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

            if (getParam('service_contract_id')) {
                $scope.chooseContract(getParam('service_contract_id'));
            }

			$scope.submit = function(status) {
				$scope.loading.submit = true;
				let data = $scope.form.submit_data;
				data.status = status;
				$.ajax({
					url: "{{ route('ServiceContractAdditionAnnex.store') }}",
					type: 'POST',
					data: data,
					success: function(response) {
						if (response.success) {
							window.location.href = "{{ route('ServiceContractAdditionAnnex.index') }}";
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
