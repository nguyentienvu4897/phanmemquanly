@php
    $form = $object_name ?? 'form';
@endphp
$scope.showSelection = @json($show_selection);
$scope.companies = @json(App\Model\Common\Company::getForSelect());
$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.parts = @json(App\Model\Common\Part::getForSelect());
$scope.employees = EMPLOYEES;
$scope.loading = {};
$scope.title = 'Tiêu đề';
let draw = 0;

$scope.{{ $form }} = {
    companies: [],
    departments: [],
    parts: [],
    employees: []
};
console.log($scope.showSelection);
$scope.getDepartmentsGroupByCompany = function () {
    if ($scope.{{ $form }}.companies && $scope.{{ $form }}.companies.length) {
        $scope.departmentsGroupByCompany = $scope.companies.filter(c => arrayInclude($scope.{{ $form }}.companies, c.id)).map(c => {
            return {
                id: c.id,
                name: c.name,
                departments: $scope.departments.filter(d => c.id == d.company_id)
            }
        })

    } else if ($scope.showSelection.part && !$scope.showSelection.department) {
        $scope.departmentsGroupByCompany = $scope.companies.filter(c => DEFAULT_USER.company_id == c.id).map(c => {
            return {
                id: c.id,
                name: c.name,
                departments: $scope.departments.filter(d => c.id == d.company_id && arrayInclude(DEFAULT_USER.manager_department_ids, d.id))
            }
        })
        console.log($scope.departmentsGroupByCompany);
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
    if ($scope.{{ $form }}.departments && $scope.{{ $form }}.departments.length) {
        $scope.partsGroupByDepartment = $scope.availableDepartments.filter(d => arrayInclude($scope.{{ $form }}.departments, d.id)).map(d => {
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
    if ($scope.{{ $form }}.companies && $scope.{{ $form }}.companies.length) {
        $scope.availableDepartments = $scope.departments.filter(d => arrayInclude($scope.{{ $form }}.companies, d.company_id));
    } else {
        $scope.availableDepartments = $scope.departments;
    }
    $scope.{{ $form }}.departments = ($scope.{{ $form }}.departments || []).filter(d => $scope.availableDepartments.find(val => val.id == d));
    $scope.changeDepartment();
    $scope.getDepartmentsGroupByCompany();
    $scope.getAvailableEmployees();
}

$scope.changeDepartment = function() {
    if ($scope.{{ $form }}.departments && $scope.{{ $form }}.departments.length) {
        $scope.availableParts = $scope.parts.filter(p => arrayInclude($scope.{{ $form }}.departments, p.department_id));
    } else {
        $scope.availableParts = $scope.parts.filter(p => $scope.availableDepartments.find(d => d.id == p.department_id));
    }
    if ($scope.availableParts.length === 0) {
        $scope.{{ $form }}.parts = ['not_in_part'];
    } else {
        $scope.{{ $form }}.parts = ($scope.{{ $form }}.parts || []).filter(p => $scope.availableParts.find(val => val.id == p));
        $scope.changePart();
    }
    $scope.getPartsGroupByDepartment();
    $scope.getAvailableEmployees();
}

$scope.changePart = function() {
    $scope.getAvailableEmployees();
}

$scope.getAvailableEmployees = function () {
    $scope.availableEmployees = $scope.employees;
    if ($scope.{{ $form }}.companies && $scope.{{ $form }}.companies.length) {
        $scope.availableEmployees = $scope.availableEmployees.filter(e => $scope.{{ $form }}.companies.find(c => c == e.company_id));
    }

    if ($scope.{{ $form }}.departments && $scope.{{ $form }}.departments.length) {
        $scope.availableEmployees = $scope.availableEmployees.filter(e => $scope.{{ $form }}.departments.find(c => c == e.department_id));
    }

    if ($scope.{{ $form }}.parts && $scope.{{ $form }}.parts.length && $scope.{{ $form }}.parts[0] !== 'not_in_part') {
        $scope.availableEmployees = $scope.availableEmployees.filter(e => $scope.{{ $form }}.parts.find(c => c == e.part_id));
    }
}

if ($scope.showSelection.company) {

} else if ($scope.showSelection.department) {
    $scope.{{ $form }}.companies = [{!! Auth::user()->info->company_id !!}];
    $scope.changeCompany();
} else if ($scope.showSelection.part) {
    $scope.{{ $form }}.departments = @json(Auth::user()->manage_departments);
    $scope.changeDepartment();
} else if ($scope.showSelection.employee) {
    $scope.{{ $form }}.parts = [{!! Auth::user()->info->part_id !!}];
    $scope.changePart();
} else {
    $scope.{{ $form }}.employees = [{!! Auth::user()->id !!}];
    $scope.changePart();
}

let currentFilter = {};

$scope.onClear = () => {
    $scope.{{ $form }} = {
        companies: [],
        departments: [],
        parts: [],
        employees: []
    };
    $scope.errors = {};
    setTimeout(() => {
        $('.select2').trigger('change');
        $('.select2-customers').trigger('change');
    }, 0);
    $scope.rows = [];
    $scope.total_debt = 0;
    $scope.total_debt_have = 0;
}

$scope.checkConditionSearch = () => {
    $scope.errors = {};
    let status = true;
    $scope.searchRequired.forEach(function (item) {
        if (!$scope.{{ $form }}[item] || (item === 'customers' && (!$scope.{{ $form }}[item] || !$scope.{{ $form }}[item].length))) {
            $scope.errors[item] = 'Bắt buộc chọn';
            status = false;
        }
    })
    return status;
}
