@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Phiếu yêu cầu hạch toán bổ sung
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('income_expenditure.addition_accounting_requests.form')
        <hr>

        <div class="text-right">
            @if ($object->canEdit())
            <a href="{{ route('additionAccountingRequest.edit', ['id' => $object->id]) }}" class="btn btn-success btn-cons">Sửa</a>
            @endif
            @if ($object->canApprove())
            <a href="{{ route('bill_adjust_dept.create') . '?addition_accounting_request_id='.$object->id }}" class="btn btn-success btn-cons">Lập phiếu kế toán</a>
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Không duyệt
            </button>
            @endif
            <a href="{{ route('additionAccountingRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    @include('income_expenditure.addition_accounting_requests.partials.AdditionAccountingRequestDetail')
    @include('income_expenditure.addition_accounting_requests.partials.AdditionAccountingRequest')
    <script>
        const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
        app.controller('Bill', function ($scope) {
            $scope.loading = {};
            $scope.show = true;
            $scope.isShow = 'show';
            $scope.supplier_ids = [];
            $scope.form = new AdditionAccountingRequest(@json($data), {mode: 'show', scope: $scope});
            @include('income_expenditure.addition_accounting_requests.formJs')

            $scope.reject = function(status) {
            let data = {
                comment: $scope.form.comment,
            };
            $scope.loading.submit = true;
            $.ajax({
                type: 'POST',
                url: "/admin/income-expenditure/addition_accounting_requests/" + $scope.form.id + "/reject",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('additionAccountingRequest.index') }}?type=for-approved";
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        }
        })

    </script>
@endsection
