$scope.loading = {};
$scope.errors = {};
$(document).on('click', '.customer-register', function() {
    let id = $(this).data('quotation');
    $scope.loading.customer_register = true;
    $scope.errors.customer_register = null;
    {{-- $('#customer-register-modal').modal('show'); --}}
    $.ajax({
        type: 'GET',
        url: "/admin/sale/firm-quotations/" + id + "/registerCustomerInfo",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        success: function(response) {
            if (!response.success && response.type == 'check_file') {
                swal({
                    title: response.message,
                    text: "Bạn có muốn cập nhật file đính kèm không?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        window.location.href = response.redirect_url;
                    }
                })
            } else {
                $scope.customer_register = response.data;
                $scope.loading.customer_register = false;
                $('#customer-register-modal').modal('show');
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
})

$scope.submit_customer_register = function() {
    $scope.loading.submit_customer_register = true;
    $.ajax({
        type: 'POST',
        url: "/admin/sale/firm-quotations/" + $scope.customer_register.quotation_id + "/registerCustomer",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            note: $scope.customer_register.note
        },
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
                $('#customer-register-modal').modal('hide');
                datatable.draw();
            } else {
                toastr.warning(response.message);
                $scope.errors.customer_register = response.errors;
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.submit_customer_register = false;
            $scope.$applyAsync();
        }
    });
}
