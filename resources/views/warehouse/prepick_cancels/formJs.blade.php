$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.customer_id) {
        form.products.forEach(val => {
            val.prepick_qty = 0;
        })
    } else {
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                employee_id: form.parent.created_by || DEFAULT_USER.id,
                customer_id: form.customer_id,
                products: form.products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id
                }))
            },
            success: function(response) {
                if (response.success) {
                    form.updateStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}
