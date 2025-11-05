$scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
$scope.createBarcodeModal = function(object) {
    $scope.new_barcode = {
        manufacture_id: object.manufacture_id,
    };
    $scope.current_product = object;
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
    })
    $('#createBarcode').modal('show');
}

$scope.canCreateBarcode = function(object) {
    return object && object.manufacture_id;
}

$scope.submitCreateBarcode = function() {
    var url = "{!! route('barcode.store') !!}";
    $scope.loadingBarcode = true;
    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.new_barcode,
        success: function(response) {
            if (response.success) {
                $('#createBarcode').modal('hide');
                toastr.success(response.message);
                $scope.barcodes.push(response.data);
                $scope.barcode_errors = null;
                $scope.current_product.barcode_id = response.data.id;
            } else {
                $scope.barcode_errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingBarcode = false;
            $scope.$applyAsync();
        }
    });
}
