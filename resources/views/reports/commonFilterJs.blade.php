$scope.showSelectCompanies = @json($show_select_company);
$scope.showSelectDepartments = @json($show_select_department);
$scope.showSelectParts = @json($show_select_part);
$scope.showSelectEmployees = @json($show_select_employee);
$scope.companies = @json(App\Model\Common\Company::getForSelect());
$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.parts = @json(App\Model\Common\Part::getForSelect());
$scope.employees = EMPLOYEES;
$scope.loading = {};
$scope.title = 'Tiêu đề';
let draw = 0;

$scope.form = {
    companies: [],
    departments: [],
    parts: [],
    employees: []
};

$scope.getDepartmentsGroupByCompany = function () {
    if ($scope.form.companies && $scope.form.companies.length) {
        $scope.departmentsGroupByCompany = $scope.companies.filter(c => arrayInclude($scope.form.companies, c.id)).map(c => {
            return {
                id: c.id,
                name: c.name,
                departments: $scope.departments.filter(d => c.id == d.company_id)
            }
        })
    } else {
        $scope.departmentsGroupByCompany = $scope.companies.map(c => {
            return {
                id: c.id,
                name: c.name,
                departments: $scope.departments.filter(d => c.id == d.company_id)
            }
        })
    }
}

$scope.getPartsGroupByDepartment = function () {
    if ($scope.form.departments && $scope.form.departments.length) {
        $scope.partsGroupByDepartment = $scope.availableDepartments.filter(d => arrayInclude($scope.form.departments, d.id)).map(d => {
            return {
                id: d.id,
                name: d.name,
                parts: $scope.parts.filter(p => d.id == p.department_id)
            }
        })
    } else {
        $scope.partsGroupByDepartment = $scope.availableDepartments.map(d => {
            return {
                id: d.id,
                name: d.name,
                parts: $scope.parts.filter(p => d.id == p.department_id)
            }
        })
    }
    $scope.partsGroupByDepartment = $scope.partsGroupByDepartment.filter(p => p.parts.length)
}

$scope.availableDepartments = $scope.departments;
$scope.availableParts = $scope.parts;
$scope.availableEmployees = $scope.employees;
$scope.getDepartmentsGroupByCompany();
$scope.getPartsGroupByDepartment();

$scope.changeCompany = function() {
    if ($scope.form.companies && $scope.form.companies.length) {
        $scope.availableDepartments = $scope.departments.filter(d => arrayInclude($scope.form.companies, d.company_id));
    } else {
        $scope.availableDepartments = $scope.departments;
    }
    $scope.form.departments = ($scope.form.departments || []).filter(d => $scope.availableDepartments.find(val => val.id == d));
    $scope.changeDepartment();
    $scope.getDepartmentsGroupByCompany();
}

$scope.changeDepartment = function() {
    if ($scope.form.departments && $scope.form.departments.length) {
        $scope.availableParts = $scope.parts.filter(p => arrayInclude($scope.form.departments, p.department_id));
    } else {
        $scope.availableParts = $scope.parts.filter(p => $scope.availableDepartments.find(d => d.id == p.department_id));
    }
    if ($scope.availableParts.length === 0) {
        $scope.form.parts = ['not_in_part'];
    } else {
        $scope.form.parts = ($scope.form.parts || []).filter(p => $scope.availableParts.find(val => val.id == p));
        $scope.changePart();
    }
    $scope.getPartsGroupByDepartment();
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

if ($scope.showSelectCompanies) {

} else if ($scope.showSelectDepartments) {
    $scope.form.companies = [{!! Auth::user()->info->company_id !!}];
    $scope.changeCompany();
} else if ($scope.showSelectParts) {
    $scope.form.departments = [{!! Auth::user()->info->department_id !!}];
    $scope.changeDepartment();
} else if ($scope.showSelectParts) {
    $scope.form.departments = [{!! Auth::user()->info->department_id !!}];
    $scope.changeDepartment();
} else if ($scope.showSelectEmployees) {
    $scope.form.parts = [{!! Auth::user()->info->part_id !!}];
    $scope.changePart();
} else {
    $scope.form.employees = [{!! Auth::user()->id !!}];
    $scope.changePart();
}

let currentFilter = {};

$scope.onClear = () => {
    $scope.form = {
        companies: [],
        departments: [],
        parts: [],
        employees: []
    };
    $scope.errors = {};
    $('.select2').trigger('change');
    $('.select2-customers').trigger('change');
    $scope.rows = [];
    $scope.total_debt = 0;
    $scope.total_debt_have = 0;
    $scope.$applyAsync();
}
