$scope.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 4)->get());
$scope.device_errors = [];
$scope.addCost = function() {
    let used = [];
    $scope.form.costs.forEach(val => {
        if (val.cost_id) used.push(val.cost_id);
    })
    const available_types = $scope.all_costs.filter(val => !arrayInclude(used, val.id));
    $scope.form.costs.push(new WarrantyReportCost({
        quantity: 1,
        price: 0,
        available_types
    }, $scope))
}

$scope.removeCost = function (index) {
    this.form.costs.splice(index, 1);
}

$scope.totalCost = function () {
    return $scope.form.costs.reduce((a, b) => a + b.total_price, 0);
}

$scope.addExternalProducts = function () {
    $scope.form.external_products[$scope.current_external_product_index].external_products.push(
        {
            product_name: '',
            quantity: 1,
            price: 0
        }
    )
}

$scope.totalAmount = function () {
    console.log($scope.form.external_products[$scope.current_external_product_index].external_products);
    return $scope.form.external_products[$scope.current_external_product_index].external_products.reduce((a, b) => a + (Number(b.total_amount) || 0 ), 0);
}

$scope.formatCurrency = function(value) {
    return Number(value).toLocaleString('en');
}

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
    let inputId = `#document${$scope.addition_attachments.length-1}`;
    $timeout(function () {
        $(inputId).trigger('click')
    }, 100)
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.valid_approve_document', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$scope.getSubmitData = function (status) {
    let data = {
        warranty_work_id: $scope.warranty_work_id,
        descriptions: $scope.form.descriptions,
        status,
        external_products: $scope.form.external_products,
        costs: $scope.form.costs.map(val => val.submit_data),
    }
    console.log(data);
    data = jsonToFormData(data);

    $scope.form.costs.forEach((val, ic) => {
        if (val.addition_attachments) {
            val.addition_attachments.forEach((a, ia) => {
                if (a.submit_data) data.append(`costs[${ic}][attachments][${ia}]`, a.submit_data);
            })
        }
    })

    $scope.addition_attachments.forEach((val, index) => {
        data.append('attachments[]', $('#document' + index).get(0).files[0]);
    });
    return data;
}

$scope.addReportProduct = function (recipe_product) {
    $scope.device_errors = null;
    sendRequest({
        type: 'GET',
        url: `/admin/sale/device-error-groups/${recipe_product.group_id}/getListByGroup`,
        success: function(response) {
            if (response.success) {
                const data = response.data;
{{--                $scope.device_errors = data;--}}
                $scope.device_error_groups = data;

                console.log($scope.device_errors);
                for(let i = 0; i < $scope.form.external_products.length; i++) {
                    if($scope.form.external_products[i].warranty_work_product_id == recipe_product.external_id) {
                        $scope.current_external_product_index = i;
                    }
                }

                for(let i = 0; i < $scope.form.descriptions.length; i++) {
                    if($scope.form.descriptions[i].warranty_work_product_id == recipe_product.external_id) {
                        $scope.current_description_index = i;

                        if( $scope.form.descriptions[i].device_error_group_id ) {
                            $scope.device_errors = $scope.device_error_groups.find(val => val.id == $scope.form.descriptions[i].device_error_group_id).device_errors;
                        }

                    }
                }
                $scope.group_id_current = recipe_product.group_id;
                $("#addWarrantyReportProduct").modal('show');
            }
        }
    }, $scope);
}

$scope.changeDeviceError = function() {
    console.log($scope.form.descriptions[$scope.current_description_index]);
    for(let i = 0; i < $scope.device_errors.length; i++) {
        if($scope.device_errors[i].id == $scope.form.descriptions[$scope.current_description_index].device_error_id) {
            $scope.form.descriptions[$scope.current_description_index].description_problem = $scope.device_errors[i].description
            $scope.form.descriptions[$scope.current_description_index].cause_analysis = $scope.device_errors[i].reason
            $scope.form.descriptions[$scope.current_description_index].how_to_fix = $scope.device_errors[i].solution
            $scope.form.descriptions[$scope.current_description_index].device_error_group_id = $scope.error_group_id
        }
    }
}

$scope.updateTotalAmount = function (product) {
    const price = Number(product.price) || 0;
    const quantity = Number(product.quantity) || 0;
    const vat_percent = Number(product.vat_percent) || 0;
    const total = price * quantity;
    product.total_amount = total + roundNumber(total * vat_percent / 100);
}

$scope.removeExternalProduct = function(index) {
    $scope.form.external_products[$scope.current_external_product_index].external_products.splice(index, 1);
}
