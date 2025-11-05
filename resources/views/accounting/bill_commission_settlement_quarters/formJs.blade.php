{{--<script>--}}
$scope.departments = @json(\App\Model\Common\Department::getForSelect(true));
$scope.type_objects = @json(\App\Model\Accounting\BillCommissionSettlementQuarter::getTypeObjects());
{{-- $scope.periods = @json(\App\Model\Common\Company::getPeriods()); --}}
$scope.years = @json(\App\Model\Common\Company::getYears());
$scope.configs = @json(\App\Model\Common\Company::getAllPeriods());
$scope.parts = [];
$scope.onChangeDepartment = function () {
    $scope.form.employees = [];
    $scope.parts = @json(\App\Model\Common\Part::getForSelect()).filter(val => val.department_id == $scope.form.department_id);
}
$scope.onChangePart = function () {
    $scope.form.employees = [];
}

$scope.changePeriod = function () {
    let objIndex = $scope.periods.findIndex(val => val.period == $scope.form.period);
    let period = $scope.periods[objIndex];
    $scope.form.date_from = period.date_from;
    $scope.form.date_to = period.date_to;
}



$scope.changeYear = function () {
    $scope.form.date_from = '';
    $scope.form.date_to = '';
    if (!$scope.form.year) {
        $scope.periods = [];
        $scope.form.year = '';
        $scope.form.period = '';
    }
    let config = $scope.configs.find(val => val.year == $scope.form.year);
    $scope.periods = config ? config.details : [];
}

$scope.changePeriod = function () {
    let objIndex = $scope.periods.findIndex(val => val.period == $scope.form.period);
    let period = $scope.periods[objIndex];
    $scope.form.date_from = period ? period.date_from  : '';
    $scope.form.date_to = period ? period.date_to : "";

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








