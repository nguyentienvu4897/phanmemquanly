@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu yêu cầu vận chuyển
@endsection

@section('content')
<div ng-controller="Bill">
    @include('delivery_requests.formShow')
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
            <a href="{{ route('delivery_requests.edit', ['id' => $data->id]) }}" class="btn btn-success btn-cons">
                Sửa
            </a>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submitDelete()">
                Xóa
            </button>
        @endif
        @if ($data->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="submitApprove()">
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitReject()">
            Không duyệt
        </button>
        @endif
        <a href="{{ route('delivery_requests.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.delivery_requests.DeliveryRequest')
<script>
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new DeliveryRequest(@json($data), { mode: 'show', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('delivery_requests.formJs')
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

    $scope.submitApprove = function () {
        sendRequest({
            type: 'POST',
            url: "{!! route('delivery_requests.approve', ['id' => $data['id']]) !!}",
            data: {
                approver_comment: $scope.form.approver_comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('delivery_requests.forApprove') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            }
        }, $scope);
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
                sendRequest({
                    type: 'POST',
                    url: "{!! route('delivery_requests.reject', ['id' => $data['id']]) !!}",
                    data: {
                        approver_comment: $scope.form.approver_comment
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_requests.forApprove') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }
        })
    }

    $scope.submitDelete = function () {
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
                sendRequest({
                    type: 'get',
                    url: "{!! route('delivery_requests.delete', ['id' => $data['id']]) !!}",
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_requests.index') }}";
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
