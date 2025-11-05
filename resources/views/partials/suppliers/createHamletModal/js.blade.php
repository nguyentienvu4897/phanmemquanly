$scope.createHamletModal = function(object) {
    <!-- document.getElementById("createHamletForm").reset(); -->
    $scope.hamlet = {
        _token: CSRF_TOKEN,
        nation_id: object.nation_id.toString(),
        province_id: object.province_id.toString(),
        district_id: object.district_id.toString(),
        ward: object.ward_id.toString()
    };
    $scope.current_place = object;
    setTimeout(() => {
        $('.select2-create').trigger('change');
    })
    $('#createHamlet').modal('show');
}

$scope.canCreateHamlet = function(object) {
    return object && object.nation_id && object.province_id && object.district_id && object.ward_id;
}

$('#createHamletForm').submit(function(e) {
    e.preventDefault();
    var url = "{!! route('hamletStore') !!}";
    $scope.loading = true;
    $scope.$apply();
    $.post(url, $scope.hamlet, function(response) {
        if (response.success) {
            $('#createHamlet').modal('hide');
            toastr.success(response.message);
            $scope.hamlet_errors = null;
            $scope.hamlets[$scope.hamlet.ward].push(response.data);
            $scope.current_place.hamlet_id = response.data.id;
        } else {
            $scope.hamlet_errors = response.errors;
            toastr.warning(response.message);
        }
        $scope.loading = false;
        $scope.$applyAsync();
    });
})

$('#createHamlet .select2-create').select2({
    dropdownParent: $('#createHamlet .modal-content')
});
