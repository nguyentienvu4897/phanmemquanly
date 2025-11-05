$scope.getDetail = function(form) {
    sendRequest({
        type: 'GET',
        url: "{{ route('prepickExtendRequest.getDataToCreate') }}",
        success: function(response) {
            if (response.success) {
                form.updateProducts(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.getFileName = getFileName;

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
