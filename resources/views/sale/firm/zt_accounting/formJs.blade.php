{{--<script>--}}
$scope.approve_comment = null;
$scope.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));

@include('partials.modals.js.searchEmployeeJs')

$scope.$on('employeeApprove', function(event, data) {
    swal({
        title: "Xác nhận!",
        text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${data.name} duyệt hiệu lực? <br>
        <div class="form-group text-left">
            <label class="form-label">Ghi chú chuyển duyệt</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" id="text"></textarea>
            <span class="invalid-feedback d-none" role="alert" id="required_note">
                <strong>Bạn phải nhập ghi chú chuyển duyệt</strong>
            </span>
        </div>`,
        html: true,
        type: "warning",
        showCancelButton: true,
        closeOnConfirm: false,
        // showLoaderOnConfirm: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
    }, function(isConfirm) {
        let val = document.getElementById('text').value;
        if (isConfirm === false) return false;
        if (val === "") {
            $('#required_note').removeClass('d-none').addClass('d-block')
            return false
        } else {
            $scope.approve(false, data.id, val);
        }
    })
});

$scope.approve = function(status, approver_id = null, note = null) {
    let data = $scope.form.submit_data;
    data.status = status ? 1 : 0;
    data.approver_id = approver_id;
    data.note = status ? $scope.approve_comment : note;

    if ($scope.check_bonus_contract_before_vat && $scope.form.additional_cost_contract != 0) {
        toastr.warning('Đề xuất không hợp lệ. Vui lòng kiểm tra lại mục 14.1!');
        return;
    }

    if(!$scope.isBigBoss && $scope.check_bonus_contract_before_vat && !note) {
        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
        return;
    }

    if($scope.isBigBoss && $scope.form.checkBonusContractApprove()) {
        swal({
            title: "Xác nhận!",
            text: `Tiền thưởng thực hiện hợp đồng vượt quy chế, bạn có đồng ý duyệt không? <br>`,
            html: true,
            type: "warning",
            showCancelButton: true,
            closeOnConfirm: false,
            // showLoaderOnConfirm: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
        }, function(isConfirm) {
        if (isConfirm === false) return false;

        if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
                $scope.submitForm(data)
            }
        })
    } else {
        if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
            if (status == false) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn không duyệt đơn hàng này? <br>
                    <div class="form-group text-left">
                        <label class="form-label">Ghi chú</label>
                        <span class="text-danger">(*)</span>
                        <textarea rows="3" class="form-control" id="text"></textarea>
                        <span class="invalid-feedback d-none" role="alert" id="required_note">
                            <strong>Bạn phải nhập ghi chú </strong>
                        </span>
                    </div>`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    let val = document.getElementById('text').value;
                    if (isConfirm === false) return false;
                    if (val === "") {
                        $('#required_note').removeClass('d-none').addClass('d-block')
                        return false
                    } else {
                        data.note = val;
                        $scope.submitForm(data);
                    }
                })
            } else {
                $scope.submitForm(data)
            }
            
        }
    }

}

$scope.submitForm = function (data) {
    $scope.loading.submit = true;
    $scope.errors = null;
    $.ajax({
        type: 'POST',
        url: "{{ route('firmContract.approve', $contract->id) }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data,
        success: function(response) {
            if (response.success) {

                toastr.success(response.message);
                $('#validApprove').modal('hide');
                window.location.href = "{{ route('zt.firmContract.index', ['contract_type' => $contract->type]) }}&type=waiting";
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

$scope.reject = function () {
    swal({
        title: "Xác nhận!",
        text: `Bạn chắc chắn không duyệt hợp đồng này? <br>
        <div class="form-group text-left">
            <label class="form-label">Ghi chú</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" id="text"></textarea>
            <span class="invalid-feedback d-none" role="alert" id="required_note">
                <strong>Bạn phải nhập ghi chú </strong>
            </span>
        </div>`,
        html: true,
        type: "warning",
        showCancelButton: true,
        closeOnConfirm: false,
        // showLoaderOnConfirm: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
    }, function(isConfirm) {
        let val = document.getElementById('text').value;
        if (isConfirm === false) return false;
        if (val === "") {
            $('#required_note').removeClass('d-none').addClass('d-block')
            return false
        } else {
            $scope.approve(false, null, val);
        }
    })
}

@include('partials.modals.js.searchContractUnfinished')
