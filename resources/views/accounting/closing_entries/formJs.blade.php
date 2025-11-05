$scope.errors = {};
$scope.works = @json(\App\Model\Accounting\Work::getForSelect());
$scope.years = @json(\App\Model\Common\Company::getYears());
$scope.departments = @json(\App\Model\Common\Department::getForSelect());




