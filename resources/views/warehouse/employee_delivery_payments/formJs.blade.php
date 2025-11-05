$scope.loading = {};
let draw = 0;

$scope.arrayInclude = arrayInclude;
$scope.getFileName = getFileName;

$scope.getDetails = function() {
    draw++;
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('employeeDeliveryPayment.getDetails') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            ...$scope.form.submit_data,
            draw: draw
        },
        success: function(response) {
            if (response.success && response.draw == draw) {
                let details = response.data.details;
                details.sort((a, b) => new Date(a.received_time).getTime() - new Date(b.received_time).getTime());
                $scope.form.details = details;
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.search = false;
            $scope.$applyAsync();
        }
    });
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
