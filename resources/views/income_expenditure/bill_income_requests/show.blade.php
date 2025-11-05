@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu đề nghị thu tiền
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_income_requests.formShow')
    <hr>
    <div class="text-right">

        @if (auth()->user()->can('Kế toán thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
        <a href="{{route('bill_income.create')}}?bill_income_request_id={{$data['id']}}" class="btn btn-success btn-cons" >
            Tạo phiếu thu
        </a>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitReject()" ng-disabled="loading.submit">
            Không duyệt
        </button>
        @endif
        <a href="{{ route('bill_income_request.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillIncomeRequest')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillIncomeRequest(@json($data), { mode: 'edit', scope: $scope});
    console.log($scope.form);
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_income_requests.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_income_request.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },

            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_income_request.forAccounting') }}";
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
                    url: "{!! route('bill_income_request.changeStatus', ['id' => $data['id']]) !!}",
                    data: {
                        status: 6,
                        note: $scope.form.note
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('bill_income_request.forAccounting') }}";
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
