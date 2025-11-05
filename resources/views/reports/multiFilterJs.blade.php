$scope.companies = @json(App\Model\Common\Company::getForSelect());
$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.parts = @json(App\Model\Common\Part::getForSelect());
$scope.employees = EMPLOYEES;

$scope.availableDepartments = $scope.departments;
$scope.availableParts = $scope.parts;
$scope.availableEmployees = $scope.employees;

@if (!Auth::user()->isRole('Tổng giám đốc'))
	$scope.form.companies = [{!! Auth::user()->info->company_id !!}];

	@if (!Auth::user()->isRole('Giám đốc'))
		$scope.form.departments = [{!! Auth::user()->info->department_id !!}];

		@if (!Auth::user()->isRole('Trưởng phòng'))
			$scope.form.employees = [{!! Auth::user()->id !!}];
		@endIf
	@endIf

@endIf

$scope.changeCompany = function() {
	if ($scope.form.companies && $scope.form.companies.length) {
		$scope.availableDepartments = $scope.departments.filter(d => arrayInclude($scope.form.companies, d.company_id));
	} else {
		$scope.availableDepartments = $scope.departments;
	}
	$scope.form.departments = ($scope.form.departments || []).filter(d => $scope.availableDepartments.find(val => val.id == d));
	$scope.changeDepartment();
}

$scope.changeDepartment = function() {
	if ($scope.form.departments && $scope.form.departments.length) {
		$scope.availableParts = $scope.parts.filter(p => arrayInclude($scope.form.departments, p.department_id));
	} else {
		$scope.availableParts = $scope.parts.filter(p => $scope.availableDepartments.find(d => d.id == p.department_id));
	}
	$scope.form.parts = ($scope.form.parts || []).filter(p => $scope.availableParts.find(val => val.id == p));
	$scope.changePart();
}

$scope.changePart = function() {
	if ($scope.form.parts && $scope.form.parts.length) {
		$scope.availableEmployees = $scope.employees.filter(e => arrayInclude($scope.form.parts, e.part_id));
	} else if ($scope.form.departments && $scope.form.departments.length) {
		$scope.availableEmployees = $scope.employees.filter(e => $scope.form.departments.find(d => d == e.department_id));
	} else if ($scope.form.companies && $scope.form.companies.length) {
		$scope.availableEmployees = $scope.employees.filter(e => $scope.form.companies.find(c => c == e.company_id));
	} else {
		$scope.availableEmployees = $scope.employees;
	}
	$scope.form.employees = ($scope.form.employees || []).filter(e => $scope.availableEmployees.find(val => val.id == e));
}

$scope.changeCompany();
