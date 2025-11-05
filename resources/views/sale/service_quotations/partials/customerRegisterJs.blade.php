$scope.loading = {};
$scope.errors = {};
$(document).on('click', '.customer-register', function() {
    let id = $(this).data('quotation');
    $scope.loading.customer_register = true;
    $scope.errors.customer_register = null;
    $('#customer-register-modal').modal('show');
    $.ajax({
        type: 'GET',
        url: "/admin/quotations/" + id + "/registerCustomerInfo",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        success: function(response) {
            $scope.customer_register = response.data;
            $scope.loading.customer_register = false;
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
        url: "/admin/quotations/" + $scope.customer_register.quotation_id + "/registerCustomer",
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
