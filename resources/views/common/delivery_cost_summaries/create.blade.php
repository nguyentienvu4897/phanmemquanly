@extends('layouts.app')

@section('css')
@endsection

@section('title')
Tạo tổng hợp giá vận chuyển đề xuất
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.delivery_cost_summaries.form')
</div>
@endsection

@section('script')
@include('partials.classes.common.DeliveryCostSummary')
<script>
app.controller('Common', function($scope) {
    $scope.form = new DeliveryCostSummary({
        base_quotation: @json($base)
    });
    $scope.form.note = $scope.form.base_quotation.note
    $scope.form.addQuotation();

    @include('common.delivery_cost_summaries.formJs')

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
            processData: false,
            contentType: false,
            url: "{{ route('DeliveryCostSummary.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: (data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('DeliveryCostSummary.index') }}?type=all";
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
})
</script>
@endsection
