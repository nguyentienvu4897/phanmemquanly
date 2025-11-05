@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu báo có
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_income_reports.formShow')
    <hr>
    <div class="text-right">
        <a href="{{route('bill_adjust_dept_request.create')}}?bill_income_report_detail_ids=<% form.detail_ids_need_adjust_dept %>" ng-if="form.allowAdjustDept"
           class="btn btn-primary btn-cons">
            Tạo phiếu yêu cầu điều chỉnh công nợ
        </a>
        <a href="{{ route('bill_income_report.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillIncomeReport')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const COMPANY_ACCOUNTS = @json(\App\Model\Common\Company::getAccountFroms());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillIncomeReport(@json($data), { mode: 'edit', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_income_reports.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_income_report.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },

            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_income_report.index') }}?_type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitReject = function () {
        swal({
            title: "Xác nhận!",
            text: "Bạn chắc chắn muốn thực hiện hành động này?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: false
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.status = 6;
                $scope.submit();
            }
        })
    }
})
</script>
@endsection
