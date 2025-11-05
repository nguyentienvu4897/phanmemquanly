$scope.account_companies = @json(\App\Model\Common\CompanyAccount::getForSelect());
$scope.employees = EMPLOYEES;
$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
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
