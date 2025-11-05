@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phụ lục hợp đồng vận chuyển
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.delivery_contracts.annex_form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.common.DeliveryContract')
<script>
app.controller('Common', function($scope, $http, $location, $sce) {
    $scope.form = new DeliveryContract({type: 2}, $scope);
    $scope.form.created_at = null;

    $scope.chooseDeliveryContract = function(id) {
        sendRequest({
            type: 'GET',
            url: "/admin/delivery_contracts/" + id + "/getDataForAnnex",
            success: function(response) {
                if (response.success) {
                    $scope.form.parent_contract = response.data;
                    $scope.searchDeliveryContract.close();
                    triggerSelect2();
                } else toastr.warning(response.message);
            },
        }, $scope);
    }

    $scope.searchDeliveryContract = new BaseSearchModal({
        title: "Hợp đồng vận chuyển",
        ajax: {
            url: "{!! route('deliveryContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_annex';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'created_by', orderable: false, title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {
                data: 'supplier', search_type: "select", placeholder: "Nhà cung cấp",
                column_data: @json(\App\Model\Sale\Supplier::getForSelect()),
            },
            {
                data: 'warehouse', search_type: "select", placeholder: "Kho",
                column_data: @json(\App\Model\Warehouse\Warehouse::getForSelect())
            },
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
            {
                data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                column_data: EMPLOYEES
            },
        ]
    },
    function(obj) {
        $scope.chooseDeliveryContract(obj.id);
    });

    @include('common.delivery_contracts.annex_formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryContract.annexStore') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryContract.index') }}";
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

    const urlParams = new URLSearchParams(window.location.search);
    let contract_id = urlParams.get('contract_id');

    if (contract_id) {
        $scope.chooseDeliveryContract(contract_id);
    }
})
</script>
@endsection
