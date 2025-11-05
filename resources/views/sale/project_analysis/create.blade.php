@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tạo phân tích giá
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.project_analysis.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ProjectAnalysis')
<script>
app.controller('Sale', function($scope, $http, $sce) {
    $scope.loading = {};
    $scope.form = new ProjectAnalysis({});
    $scope.isBigBoss = false;

    $scope.submitData = function (status, ignoreValidate = false) {

        $scope.errors = {};
        let quotationSubmit = $scope.form.submit_data;
        quotationSubmit.approver_id = $scope.validApprover;
        quotationSubmit.status = status;
        if (!ignoreValidate) {
            $scope.errors = $scope.form.accounting.validateBeforeSubmit(quotationSubmit, $scope.isBigBoss)
            if ($scope.errors === false || Object.keys($scope.errors).length !== 0
                || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) {
                return false;
            }
        }
        $scope.loading.submit = true;
        let data = jsonToFormData(quotationSubmit);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        let url = "{{ route('ProjectAnalysis.store') }}";
        $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('ProjectAnalysis.index') }}";
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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
    };

    @include('sale.project_analysis.formJs')

    $scope.searchQuotation = new BaseSearchModal({
        title: "Báo giá dự án",
        ajax: {
            url: "{!! route('ProjectQuotation.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'analysis'
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số báo giá"},
            {data: 'customer_id', title: "Khách hàng"},
            {data: 'created_at', title: "Ngày lập"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số báo giá"}
        ]
    }, function(obj) {
        $scope.chooseQuotation(obj.id);
    });

    $scope.chooseQuotation = function(quotation_id) {
        sendRequest({
            type: 'GET',
            url: `/admin/sale/project_quotations/${quotation_id}/getDataForAnalysis`,
            success: function(response) {
                if (response.success) {
                    let quotation = response.data;
                    $scope.form.useQuotation(quotation);
                } else {
                    toastr.warning(response.message)
                }
            },
        }, $scope);
    };

    let quotation = getParam('project_quotation_id');

    if (quotation) {
        $scope.chooseQuotation(quotation)
    }

    $scope.validApprover = null;
    $scope.addition_attachments = []
    $scope.selectValidApprover = function (employee) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn chuyển phân tích giá dự án này cho ${employee.name} duyệt? `,
            html: true,
            type: "warning",
            showCancelButton: true,
            closeOnConfirm: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            showLoaderOnConfirm: true,
        }, function(isConfirm) {
            if (isConfirm === false) return false;
            $scope.searchEmployee.close();
            $scope.validApprover = employee.id;
            $scope.submitData(null, true);
        })
    }
})
</script>
@endsection
