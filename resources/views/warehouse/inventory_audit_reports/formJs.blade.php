$scope.INVENTORY_OBJECTS = INVENTORY_OBJECTS;
$scope.loading = {};
$scope.employees = EMPLOYEES;
$scope.companies = @json(\App\Model\Common\Company::getAll());
$scope.getFileName = getFileName;
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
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

$scope.filter = () => {
    $.ajax({
        type: 'get',
        url: "{{ route('inventoryAuditReport.getData') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            date_from: $scope.form._date_from,
            date_to: $scope.form._date_to,
            warehouse_id: $scope.form.warehouse_id
        },
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
                $scope.form.details = response.data;
                $scope.form.setInventory();
                $scope.form.details.forEach (function (d) {
                    d.setAccWarehouses();
                });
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
