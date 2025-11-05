@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Chi tiết phiếu đề nghị thanh toán
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('income_expenditure.bill_payment_requests.formShow')
        <hr>
        <div class="text-right">

            @if (auth()->user()->can('Kế toán thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT)
                @if ($data['type_payment'] == 2)
                    <a href="{{route('bill_payment_authorization.create')}}?bill_payment_request_id={{$data['id']}}"
                       class="btn btn-success btn-cons">
                        Tạo phiếu ủy nhiệm chi
                    </a>
                @else
                    <a href="{{route('bill_payment.create')}}?bill_payment_request_id={{$data['id']}}"
                       class="btn btn-success btn-cons">
                        Tạo phiếu chi
                    </a>
                @endif
            @endif
            @if (auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitManagerApprove()" ng-disabled="loading.submit">
                    TP Duyệt
                </button>
            @endif
            @if (auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitAccountingDeptApprove()" ng-disabled="loading.submit">
                    KT công nợ duyệt
                </button>
            @endif
            @if (auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitChiefAccountantApprove()" ng-disabled="loading.submit">
                    KT Trưởng Duyệt
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submitSwitchBoardOfManageApprove()" ng-disabled="loading.submit">
                    Chuyển duyệt BGĐ
                </button>
            @endif
            @if (auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') && $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE)
                <button type="button" class="btn btn-success btn-cons" ng-click="submitBoardOfManagerApprove()" ng-disabled="loading.submit">
                    BGD Duyệt
                </button>
            @endif
            @if (\App\Model\IncomeExpenditure\BillPaymentRequest::canCancel($data['status']))
                <button type="button" class="btn btn-danger btn-cons" ng-click="submitReject()" ng-disabled="loading.submit">
                    Không duyệt
                </button>
            @endif

            @if(($data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_CREATING || $data['status'] == \App\Model\IncomeExpenditure\BillPaymentRequest::STATUS_REJECT) && auth()->user()->id == $data['created_by'])
                <a href="{{route('bill_payment_request.edit', $data['id'])}}" class="btn btn-success btn-cons"
                   title="Sửa"><i class="fa fa-pencil"></i> Sửa</a>

                <a href="{{route('bill_payment_request.delete', $data['id'])}}"
                   class="btn btn-danger btn-cons btn-remove"
                   title="Xóa"> Xóa</a>
            @endif
            <a href="{{ route('bill_payment_request.print', $data['id'])}}" class="btn btn-primary btn-cons"
               title="In" target="_blank"> <i class="fa fa-print"></i> In</a>

            <a href="{{ route('bill_payment_request.export', $data['id'])}}" class="btn btn-primary btn-cons"
               title="Xuất excel"> <i class="fa fa-file-excel-o"></i> Xuất Excel</a>

            <a href="{{ route('bill_payment_request.index') }}?_type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

        <div class="modal fade" id="detailDeliveryTrip" role="dialog" aria-labelledby="detailDeliveryTrip"
             aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Chi tiết chuyến xe</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">Số chuyến xe</th>
                                <th rowspan="2">Phiếu hạch toán</th>
                                <th rowspan="2">Xe tính cước</th>
                                <th rowspan="2">Số km</th>
                                <th rowspan="2">Km phụ trội</th>
                                <th colspan="2">Cước tính toán</th>
                                <th rowspan="2">Cước thực tế</th>
                                <th rowspan="2">Thuế</th>
                                <th rowspan="2">Cước sau thuế</th>
                                <th rowspan="2">Tuyến đường</th>
                                <th rowspan="2">Xe</th>
                                <th rowspan="2">Nhân viên kinh doanh</th>
                            </tr>
                            <tr>
                                <th>Chính</th>
                                <th>Phụ trội</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><% delivery_trip.name %></td>
                                <td><% detail.other_delivery_trip_accounting_code || detail.delivery_trip_accounting_code %></td>
                                <td><% delivery_trip.vehicle_category.name + ' - ' + delivery_trip.vehicle_payload.name %></td>
                                <td><% delivery_trip.total_km_actual | number %></td>
                                <td><% delivery_trip.km_additional | number %></td>
                                <td><% delivery_trip.delivery_recipe | number %></td>
                                <td><% delivery_trip.price_additional | number %></td>
                                <td><% delivery_trip.total_cost_transition | number %></td>
                                <td><% delivery_trip.delivery_tax | number %></td>
                                <td><% delivery_trip.total_cost_transition_after_vat | number %></td>
                                <td><% delivery_trip.road.name %></td>
                                <td><% delivery_trip.license_plate %> - <% delivery_trip.driver_name %></td>
                                <td><% delivery_trip.employees %></td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    @include('partials.classes.IncomeExpenditure.BillPaymentRequest')
    <script>
        const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
        app.controller('Bill', function ($scope) {
            $scope.loading = {};
            $scope.form = new BillPaymentRequest(@json($data), {mode: 'show', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            @include('income_expenditure.bill_payment_requests.formJs')
                $scope.submit = function () {

                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.mode = 'show';
                $.ajax({
                    type: 'POST',
                    url: "{{ route('bill_payment_request.update', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = $scope.form.status != 9 ? "{{ route('bill_payment_request.forApproved') }}" : "{{ route('bill_payment_request.approved') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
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
                }, function (isConfirm) {
                    if (isConfirm) {
                        // $scope.form.status = 9;
                        // $scope.submit();
                        sendRequest({
                            type: 'POST',
                            url: "{!! route('bill_payment_request.changeStatus', ['id' => $data['id']]) !!}",
                            data: {
                                status: 10,
                                reject_comment: $scope.form.reject_comment,
                                note: $scope.form.note,
                                note_accountant_dept: $scope.form.note_accountant_dept,
                                note_chief_accountant: $scope.form.note_chief_accountant,
                                note_board_of_manager: $scope.form.note_board_of_manager
                            },
                            success: function (response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('bill_payment_request.approved') }}";
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            }
                        }, $scope);
                    }
                })
            }
            $scope.submitManagerApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền đề nghị chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 3;
                $scope.submit();
            }
            $scope.submitAccountingDeptApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền đề nghị chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 4;
                $scope.submit();
            }
            $scope.submitChiefAccountantApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền đề nghị chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 6;
                $scope.submit();
            }
            $scope.submitSwitchBoardOfManageApprove = function () {
                $scope.form.status = 5;
                $scope.submit();
            }
            $scope.submitBoardOfManagerApprove = function () {
                if (!$scope.form.is_valid_money) {
                    toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền đề nghị chi không khớp nhau!');
                    return;
                }
                $scope.form.status = 6;
                $scope.submit();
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
                                window.location.href = "{{ route('bill_payment_request.index') }}?_type=all";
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
