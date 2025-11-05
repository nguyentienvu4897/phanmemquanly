{{--<script>--}}
$scope.serial_text = '';
$scope.serialArrsTmp = [];
$scope.errorsAddSerials= null;

$scope.edit_old_equiment_modal = false;
$scope.edit_extend_equiment_modal = false;

$(document).on('click', '.nav-customer .nav-link', function () {
    if ($('.tab-pane.active').length === 2) {
        let href = $(this).data('href');
        $('.tab-pane').removeClass('active');
        $(`#${href}`).addClass('active')
    }
})

$scope.addExternalEquipment = function () {
    $scope.form = {};
    $scope.errors = {};
    $scope.selectedProduct = null;
    $scope.selectedProductNoSale = null;
    $scope.selectedProductEquivalent = null;
    $scope.addSerials = [];
    $scope.edit_extend_equiment_modal = false;




    $('#externalEquipment').modal('show')
}

$scope.addOldEquipment = function () {
    $scope.form2 = {};
    $scope.edit_old_equiment_modal = false;
    $scope.errors2 = {};
    $scope.selectedProduct = null;
    $scope.addSerials = [];
    $('#oldEquipment').modal('show')
}

$scope.editExternalEquipment = function (externalEquipment) {
    $scope.edit_extend_equiment_modal = true;
    $scope.errors = {};

    $.ajax({
        type: 'GET',
        url: "{{ route('customer.getDetailExternalEquipment') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            'id' : externalEquipment.id
        },
        success: function(response) {
            $scope.form = Object.assign({}, response.data);
            $scope.addSerials = response.data.serials;
            $scope.form.product_id = response.data.product_id;
            $scope.selectedProduct = response.data.product;
            $scope.selectedProductEquivalent = response.data.product;
            $scope.form.supplier_id = response.data.supplier?.id;
            if (response.data.product_no_sale_name) $scope.form.product_no_sale = true;
        },
        error: function(e) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });

    $('#externalEquipment').modal('show')
}


$scope.addSerialToInvoiceableModal = function (oldEquipment) {
    $scope.invoiceables = oldEquipment.productExportAndBorrow;
    $scope.serialsInvoice = [];
    $scope.invoiceable_code = null;

console.log(  $scope.invoiceable )
    $scope.errorsAddSerialInvocieable = null;

    $('#addSerialToInvoiceable').modal('show')
}

$scope.editOldEquipment = function (oldEquipment) {
    $scope.edit_old_equiment_modal = true;
    $scope.addSerials = oldEquipment.serials;
    $scope.errors2 = {};

    $.ajax({
        type: 'GET',
        url: "{{ route('customer.getDetailExternalOld') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            'id' : oldEquipment.id
        },
        success: function(response) {
            $scope.form2 = Object.assign({}, response.data);
            $scope.form2.product_id = response.data.product.id;
            $scope.selectedProduct = response.data.product;
            $scope.errors2 = null;
        },
        error: function(e) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });

    $scope.$applyAsync();
    $('#oldEquipment').modal('show')
}

$scope.addProduct = function (product) {
    $scope.selectedProduct = product;
    $scope.form.product_id = product.id;

    $scope.form2.product_id = product.id;
    $('#searchProduct').modal('hide')
}

$scope.addProductEquiValent = function (product) {
    $scope.selectedProductEquivalent = product;
    $scope.form.product_id = product.id;
    $('#searchProductEquivalent').modal('hide')
}

$scope.submitExternalEquipment = function () {
    $scope.loadingAll = true;
    let url;
    if ($scope.form.id) {
        url = "{{ route('customerManager.updateExternalEquipment', ['id' => $customer->id, 'externalEquipmentId' => 'externalEquipmentId']) }}";
        url = url.replace('externalEquipmentId', $scope.form.id);
    } else {
        url = "{{ route('customerManager.addExternalEquipment', $customer->id) }}";
    }

    let data = $scope.form;
    // data.addSerials = $scope.addSerials;
    //
    // data = jsonToFormData(data);
    // $scope.addSerials.forEach((val, index) => {
    //     if (val.file_name) data.append(`addSerials[${index}][attachment]`, $('#serial_document' + index).get(0).files[0]);
    // });
    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },

        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#externalEquipment').modal('hide')
                $scope.getProductData(1);
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function () {
            $scope.loadingAll = false;
            $scope.$applyAsync();
            $('#searchProduct').modal('hide')
        }
    });
}

$scope.submitOldEquipment = function () {
    $scope.loadingAll = true;
    let url;
    if ($scope.form2.id) {
        url = "{{ route('customerManager.updateOldEquipment', ['id' => $customer->id, 'oldEquipmentId' => 'oldEquipmentId']) }}";
        url = url.replace('oldEquipmentId', $scope.form2.id);
    } else {
        url = "{{ route('customerManager.addOldEquipment', $customer->id) }}";
    }

    let data = $scope.form2;
    data.addSerials = $scope.addSerials;

    data = jsonToFormData(data);
    $scope.addSerials.forEach((val, index) => {
        if (val.file_name) data.append(`addSerials[${index}][attachment]`, $('#serial_document' + index).get(0).files[0]);
    });

    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        processData: false,
        contentType: false,
        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#oldEquipment').modal('hide')
                $scope.getProductData(1);
            } else {
                $scope.errors2 = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function () {
            $scope.loadingAll = false;

            $scope.$applyAsync();
            $('#searchProduct').modal('hide')
        }
    });
}

$scope.deleteOldEquipment = function (oldEquipment) {
    swal({
        title: "Đồng ý xóa ?",
        text: "Bạn có chắc chắn muốn thực hiện?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true,
        closeOnCancel: true
    }, function (isConfirm) {
        if (isConfirm) {
            url = "{{ route('customerManager.deleteOldEquipment', ['oldEquipmentId' => 'oldEquipmentId']) }}";
            url = url.replace('oldEquipmentId', oldEquipment.id);
            sendRequest({
                type: 'GET',
                url: url,
                data: oldEquipment,
                success: function (response) {
                    if (response.success) {
                        $scope.getProductData(1);
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
            });
        }
    })
}

$scope.deleteExternalEquipment = function (exEquipment) {
    swal({
        title: "Đồng ý xóa ?",
        text: "Bạn có chắc chắn muốn thực hiện?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true,
        closeOnCancel: true
    }, function (isConfirm) {
        if (isConfirm) {
            url = "{{ route('customerManager.deleteExternalEquipment', ['exEquipmentId' => 'exEquipmentId']) }}";
            url = url.replace('exEquipmentId', exEquipment.id);
            sendRequest({
                type: 'GET',
                url: url,
                data: exEquipment,
                success: function (response) {
                    if (response.success) {
                        $scope.getProductData(1);
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
            });
        }
    })
}


$scope.addOneLineSerial = function () {
    $scope.serialArrsTmp.push({})
}

$scope.removeLineSerial = function (index) {
    $scope.serialArrsTmp.splice(index, 1);
}
