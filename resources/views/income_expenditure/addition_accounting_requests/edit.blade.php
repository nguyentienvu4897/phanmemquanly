@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Phiếu yêu cầu hạch toán bổ sung - {{ $data->code }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.addition_accounting_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và gửi duyệt
        </button>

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
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new AdditionAccountingRequest(@json($data), { mode: 'edit', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    $scope.supplier_ids = [];
    @include('income_expenditure.addition_accounting_requests.formJs')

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
            url: "{{ route('additionAccountingRequest.update', ['id' => $data->id]) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('additionAccountingRequest.index') }}?type=all";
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

    $scope.deleteFile = function(file) {
    swal({
        title: "Xác nhận!",
        text: `Bạn chắc chắn muốn xóa file này?`,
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
                url: "{{ route('additionAccountingRequest.deleteFile', $data->id) }}",
                data: {
                    file: file
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $scope.form.attachments = response.data.attachments;
                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, $scope);
        }
    })
}


})

</script>
@endsection
