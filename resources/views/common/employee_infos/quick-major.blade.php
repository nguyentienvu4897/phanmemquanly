$(document).on('click', '.btn_quick_major', function () {
    $scope.createMajor = {};
    $scope.$apply();
    $('#createMajor').modal('show');
})

$('#createMajorForm').submit(function (e) {
    e.preventDefault();
    var url = "{!! route('majorStore') !!}",
        data = $scope.createMajor;
    $scope.loading = true;
    $scope.$apply();
    $.ajax({
        type: 'POST',
        url: url,
        headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
        data: data,
        success: function(response) {
            if (response.success) {
            $('#createMajor').modal('hide');
                $scope.majors.push(response.data);

                toastr.success(response.message);
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
        complete: function() {
            $scope.loading = false;
            $scope.$applyAsync();
        }
        
    });
    
})
