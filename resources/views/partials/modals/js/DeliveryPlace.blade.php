if (!$scope.provinces) $scope.provinces = {};
if (!$scope.districts) $scope.districts = {};
if (!$scope.wards) $scope.wards = {};
if (!$scope.hamlets) $scope.hamlets = {};
$scope.data_loading = {};

$scope.place = {};

@include('partials.modals.js.locationJs')

$scope.createDeliveryPlaceModal = function(customer, object = null) {
    $scope.current_customer = customer;
    $scope.current_object = object;
    $scope.place = new DeliveryPlace({
        customer_id: customer.id,
        nation_id: VN_ID
    });
    $scope.getProvinces($scope.place.nation_id, $scope.place, '#delivery_province');
    $scope.$applyAsync();
    $scope.place_errors = null;
    $('#deliveryPlaceModal').modal('show');
}

$scope.editDeliveryPlaceModal = function(customer, place, object = null) {
    $scope.current_customer = customer;
    $scope.current_object = object;
    $scope.place = new DeliveryPlace(place);
    $scope.place.root = place;
    $scope.place_errors = null;
    $('#deliveryPlaceModal').modal('show');
    $scope.data_loading.location_info = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('getLocationDetails') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: place.data_to_get_detail,
        success: function(response) {
            if(response.success) {
                $scope.provinces[response.nation_id] = response.provinces;
                $scope.districts[response.province_id] = response.districts;
                $scope.wards[response.district_id] = response.wards;
                $scope.hamlets[response.ward_id] = response.hamlets;
                $scope.data_loading.location_info = false;
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
}

$scope.submitPlace = function() {
    $scope.data_loading.place = true;
    if ($scope.place.id) {
        $.ajax({
            type: 'PUT',
            url: "/admin/customers/delivery/" + $scope.place.id,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.place.submit_data,
            success: function(response) {
                if(response.success) {
                    $scope.place.root.setPlace(response.data);
                    if ($scope.current_object) $scope.current_object.chooseDeliveryPlace($scope.place.root.id);
                    toastr.success(response.message);
                    $('#deliveryPlaceModal').modal('hide');
                } else {
                    toastr.warning(response.message);
                    $scope.place_errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.data_loading.place = false;
                $scope.$applyAsync();
            }
        });
    } else {
        $.ajax({
            type: 'POST',
            url: "{{ route('customerAddDelivery') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.place.submit_data,
            success: function(response) {
                if(response.success) {
                    let place = new DeliveryPlace(response.data);
                    $scope.current_customer.addDeliveryPlace(place);
                    if ($scope.current_object) $scope.current_object.chooseDeliveryPlace(place.id);
                    toastr.success(response.message);
                    $('#deliveryPlaceModal').modal('hide');
                } else {
                    toastr.warning(response.message);
                    $scope.place_errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.data_loading.place = false;
                $scope.$applyAsync();
            }
        });
    }
}

$(document).on('focus', 'select.select2-modal-delivery-place', function() {
    $(this).select2({
        dropdownParent: $('#deliveryPlaceModal .modal-content')
    }).select2('open');
})

$('#deliveryPlaceModal').on('shown.bs.modal', function() {
    $(this).find('select').trigger('change');
})


$scope.removeDeliveryPlace = function(customer, place) {
    let customer_id = customer.id;
    $scope.current_customer = customer;

    swal({
        title: "Xác nhận xóa!",
        text: "Bạn chắc chắn muốn xóa địa chỉ giao hàng này?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                type: 'GET',
                url: "/admin/customers/delivery/" + place.id + "/delete",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    customer_id: customer_id
                },
                success: function(response) {
                    if(response.success) {
                        $scope.current_customer.removeDeliveryPlace(place);
                        $scope.$applyAsync();
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }
    })
}
