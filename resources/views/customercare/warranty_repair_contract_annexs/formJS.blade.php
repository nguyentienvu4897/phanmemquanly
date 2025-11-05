$scope.account_companies = @json(\App\Model\Common\CompanyAccount::getForSelect());
$scope.employees = EMPLOYEES;


$scope.type_text = function(type) {
    const TYPES = {
      'tp': 'Tân Phát',
      'tpc': 'Tân Phát CC',
      'ncck': 'Nhà cung cấp khác',
      'new': 'Nhà cung cấp khác'
    }
    return TYPES[type]
}

$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])


