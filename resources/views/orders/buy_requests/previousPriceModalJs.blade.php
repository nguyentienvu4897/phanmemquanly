$scope.showPreviousPrice = function(product, form) {
    $scope.loading.previous = true;
    $('#previousPriceModal').modal('show');
    $scope.current_form = form;
    $scope.current_product = product;
    $.ajax({
        type: 'GET',
        url: "{{ route('buyContract.showPreviousPrice') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            product_id: product.product_id,
            time: form._created_at
        },
        success: function(response) {
            if (response.success) {
                $scope.previous_prices = response.data;
                $scope.previous_prices.forEach(val => val.supplier_price = Number(val.supplier_price))
            } else {
                toastr.warning(response.message);
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.previous = false;
            $scope.$applyAsync();
        }
    });
}
