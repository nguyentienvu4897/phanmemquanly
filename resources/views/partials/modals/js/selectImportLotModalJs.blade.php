$scope.searchImportLotQuery = {};

$scope.selectImportLot = function(obj, product_id, unit_id, position_id, company_id = null) {
    $("#searchImportLot").modal('show');
    $scope.import_lot_obj = obj;
    $scope.loading.lot = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('warehouseInfo.getLotsInPosition') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            product_id, unit_id, position_id, company_id
        },
        success: function(response) {
            if (response.success) {
                $scope.lots = response.data;
            } else {
                toastr.warning(response.message);
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.lot = false;
            $scope.$applyAsync();
        }
    });
};
