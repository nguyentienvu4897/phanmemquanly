{{--<script>--}}
$scope.loading = {};
$scope.form.vehicle_is_tanphat = 0;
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

$scope.getVehicleInfo = function(form) {
    if (!form.vehicle_id) form.recipe = null;
    else {
        sendRequest({
            type: 'GET',
            url: "{{ route('otherDeliveryTrip.getVehicleInfo') }}?vehicle_id=" + form.vehicle_id,
            success: function(response) {
                if (response.success) {
                    form.recipe = response.data;
                    form.vehicle_owner = response.data.vehicle_owner;
                    form.vehicle_company = response.data.vehicle_company;

                    $scope.form.vehicle_is_tanphat = response.data.is_tanphat;

{{--                    form.roads = response.data.roads;--}}
                } else {
                    toastr.warning(response.message);
                }
            },
        }, $scope);
    }
}

$scope.chaneVehicleCategory = function (vehicle_category_id) {
    if (! vehicle_category_id) {
        $scope.form.vehicle_payloads = [];
        return;
    }

    $.ajax({
        type: 'GET',
        url: '/admin/price-list-valid-deliveries/getVehiclePayloads/' + vehicle_category_id,
        headers: {
            'X-CSRF-TOKEN': "{{csrf_token()}}"
        },
        success: function(response) {
            $scope.form.vehicle_payloads = response.data;
        },
        error: function(e) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
}

