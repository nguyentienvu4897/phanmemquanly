@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu yêu cầu điều chỉnh công nợ
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_adjust_dept_requests.formShow')
    <hr>
    <div class="text-right">

        @if (auth()->user()->can('Kế toán thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillAdjustDeptRequest::STATUS_AWAITING_APPROVE)
        <a href="{{route('bill_adjust_dept.create')}}?bill_adjust_dept_request_id={{$data['id']}}" class="btn btn-success btn-cons" >
            Tạo phiếu kế toán
        </a>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitReject()">
            Không duyệt
        </button>
        @endif
        <a href="{{ route('bill_adjust_dept_request.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillAdjustDeptRequest')
<script>
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillAdjustDeptRequest(@json($data), { mode: 'show', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_adjust_dept_requests.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_adjust_dept_request.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },

            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_adjust_dept_request.forAccounting') }}";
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
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                // $scope.form.status = 6;
                // $scope.submit();
                sendRequest({
                    type: 'POST',
                    url: "{!! route('bill_adjust_dept_request.changeStatus', ['id' => $data['id']]) !!}",
                    data: {
                        status: 6,
                        note_reject: $scope.form.note_reject
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('bill_adjust_dept_request.forAccounting') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }
        })
    }
})
</script>
@endsection
