$scope.loading = {};

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'nhan_su': getEmployeeValidate,
}

function getEmployeeValidate() {
    let employee_id = $scope.form.employees.map((e, i) => 'employees.' + i + '.employee_id');
    return [...employee_id, 'employees'];
}

function getProductValidate() {
    return [];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}
