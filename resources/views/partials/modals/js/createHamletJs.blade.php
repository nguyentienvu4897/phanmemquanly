$scope.createHamletModal = function(object) {
    $scope.hamlet = {
        _token: CSRF_TOKEN,
        nation_id: object.nation_id,
        province_id: object.province_id,
        district_id: object.district_id,
        ward: object.ward_id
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

$scope.submitCreateHamlet = function() {
    var url = "{!! route('hamletStore') !!}";
    $scope.data_loading.create_hamlet = true;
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
        $scope.data_loading.create_hamlet  = false;
        $scope.$applyAsync();
    });
}

$('#createHamlet .select2-create').select2({
    dropdownParent: $('#createHamlet .modal-content')
});
