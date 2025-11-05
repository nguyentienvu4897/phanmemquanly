{{--<script>--}}
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.type_objects = @json(\App\Model\Accounting\BillBonusBusiness::getTypeObjects());
$scope.periods = @json(\App\Model\Common\Company::getPeriods());
$scope.getFileName = getFileName;
$scope.employees = EMPLOYEES;
console.log($scope.periods);
$scope.parts = [];
$scope.onChangeDepartment = function () {
    $scope.form.employees = [];
    console.log($scope.form.department_settlement_id);
    $scope.parts = @json(\App\Model\Common\Part::getForSelect()).filter(val => val.department_id == $scope.form.department_settlement_id);
}
$scope.onChangePart = function () {
    $scope.form.employees = [];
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








