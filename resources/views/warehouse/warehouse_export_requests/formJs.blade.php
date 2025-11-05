$scope.getFileName = getFileName;
$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.warehouse_id) {
        [...form.products, ...form.accessories].forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
        })
    } else {
        console.log(form);
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                firm_contract_id: form.parent.firm_contract_id,
                employee_id: form.parent.created_by,
                warehouse_id: form.warehouse_id,
                customer_id: form.customer_id,
                products: [...form.products, ...form.accessories].map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                }))
            },
            success: function(response) {
                if (response.success) {
                    form.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'phu_kien': getAccessoryValidate,
}

function getAccessoryValidate() {
    let qty = $scope.form.accessories.map((e, i) => 'products.' + i + '.qty');
    return [...qty];
}

function getProductValidate() {
    let qty = $scope.form.products.map((e, i) => 'products.' + i + '.qty');
    return [...qty];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})
