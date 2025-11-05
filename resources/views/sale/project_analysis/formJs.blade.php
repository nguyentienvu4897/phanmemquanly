$scope.roles = @json(\App\Model\Common\Role::getForSelect());
$scope.loading = {};
$scope.errors = {};

$scope.enableEdit = function (type) {
    $scope.changeType = type;
}

$scope.validApprover = null;
$scope.selectValidApprover = function (employee) {
    $scope.validApprover = employee;
    $scope.$apply();
    $scope.searchEmployee.close();
}
 $scope.sendApproveValid = () => {
    if (!$scope.validApprover) {
        $scope.errors = {
            valid_approver_id: ['Vui lòng chọn người duyệt hiệu lực']
        }
        return false;
    }
    $scope.submitData(2);
}

$scope.tabs = {
    'hach_toan': getAccountingValidate,
}

function getAccountingValidate() {
    return ['source_of_capital', 'expected_effect_percent'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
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

$(document).on('click', '.nav-quotation-detail .nav-link', function () {
    let href = $(this).attr('href');
    if ($(`${href} .nav-item`).length) {
        $(`${href} .nav-link:first`).addClass('active')
        $(`${href} .tab-pane:first`).addClass('active')
    }
})

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hiệu lực báo giá dự án', 'callback' => '$scope.selectValidApprover(obj)', 'title' => 'Người duyệt hiệu lực báo giá'])

$scope.selectValidApprover = function (employee) {
    console.log(employee)
    $scope.form.approver = employee;
    $scope.searchEmployee.close();
    $scope.$apply();
}

$scope.str2Number = function (str) {
    return Number(str);
}
