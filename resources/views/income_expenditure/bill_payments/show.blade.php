@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Chi tiết phiếu chi tiền
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('income_expenditure.bill_payments.formShow')
        <hr>
        <div class="text-right">
            @if(auth()->user()->can('Thủ quỹ duyệt phiếu chi') && $data->status == \App\Model\IncomeExpenditure\BillPayment::STATUS_AWAITING_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitAndApprove()" ng-disabled="loading.submit">
                    Duyệt phiếu chi
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="submitCancel()" ng-disabled="loading.submit">
                    Hủy phiếu chi
                </button>
            @endif

            @if(auth()->user()->can('Kế toán trưởng duyệt phiếu chi') && $data->status == \App\Model\IncomeExpenditure\BillPayment::STATUS_AWAITING_ACCOUNTING_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitAndAccountingApprove()" ng-disabled="loading.submit">
                    Kế toán duyệt phiếu chi
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="submitCancel()" ng-disabled="loading.submit">
                    Hủy phiếu chi
                </button>
            @endif

            @if($data->status == \App\Model\IncomeExpenditure\BillPayment::STATUS_CREATING && auth()->user()->id == $data->created_by)
                <a href="{{route('bill_payment.edit', $data->id)}}" class="btn btn-success btn-cons"
                   title="Sửa"><i class="fa fa-pencil"></i> Sửa</a>

                <a href="{{route('bill_payment.delete', $data->id)}}"
                   class="btn btn-danger btn-cons btn-remove"
                   title="Xóa"> Xóa</a>
            @endif
            <a href="{{ route('bill_payment.print', $data->id)}}" class="btn btn-primary btn-cons"
               title="In" target="_blank"> <i class="fa fa-print"></i> In</a>

            <a href="{{ route('bill_payment.export', $data->id)}}" class="btn btn-primary btn-cons"
               title="Xuất excel"> <i class="fa fa-file-excel-o"></i> Xuất Excel</a>

            <a href="{{ route('bill_payment.index') }}?_type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    @include('partials.classes.IncomeExpenditure.BillPayment')
    <script>
        const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
        const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
        app.controller('Bill', function ($scope) {
            $scope.loading = {};
            $scope.form = new BillPayment(@json($data), {mode: 'show', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            @include('income_expenditure.bill_payments.formJs')
                $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('bill_payment.update', $data->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('bill_payment.approved') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function () {
                        $scope.loading.submit = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.submitCancel = function () {
                swal({
                    title: "Xác nhận!",
                    text: "Bạn chắc chắn muốn thực hiện hành động này?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        $scope.form.status = 4;
                        $scope.submit(4);
                    }
                })

            }

            $scope.submitAndApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 3;
                $scope.submit(3);
            }

            $scope.submitAndAccountingApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 2; // kế toán duyệt đổi trạng thái sang chờ thủ quỹ duyệt
                $scope.submit(2);
            }
        })

        $(document).on('click', '.btn-remove', function (e) {
            e.preventDefault();
            url = $(this).attr('href') + '?type=ajax';
            swal({
                title: "Xác nhận!",
                text: "Bạn chắc chắn muốn thực hiện hành động này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function (isConfirm) {
                if (isConfirm) {
                    sendRequest({
                        type: 'GET',
                        url: url,
                        success: function (response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.href = "{{ route('bill_payment.index') }}";
                            } else {
                                toastr.warning(response.message);
                            }
                        }
                    });
                }
            })
        })
    </script>
@endsection
