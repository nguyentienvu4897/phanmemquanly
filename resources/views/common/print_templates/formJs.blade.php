
$scope.suppliers = @json($suppliers);
$scope.types = @json($types);

$scope.getVariables = function (type) {
    $.ajax({
        type: 'GET',
        url: "{{ route('print-template-variable.get-variables') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            template_type_id: type
        },
        success: function(response) {
            $scope.form.variables = response.data;
        },
        error: function(e) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
}

$scope.getVariables($scope.form.type)
