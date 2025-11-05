$scope.loading = {};

$scope.getMovingNorm = function() {
    sendRequest({
        type: "GET",
        url: "{{ route('MovingNorm.getData') }}",
        success: function(response) {
            if (response.success) {
               $scope.form.moving_norm = response.data;
            } else toastr.warning(response.message);
        }
    }, $scope)
}

$scope.getMovingNorm();
