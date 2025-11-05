
{{-- <script> --}}
    $scope.form = {
        department_id: '',
        company_id: '',
        brand_employee_id: '',
        buy_employee_id: ''
    }

    if (permissions.is_all_company) {
        $scope.availableCompanies = @json(\App\Model\Common\Company::getForSelect());
        $scope.availableDepartments = @json($departments);
        $scope.availableParts = @json(\App\Model\Common\Part::getForSelect());
        $scope.availableEmployees = EMPLOYEES;
    }
    else if (permissions.is_company) {
        $scope.availableDepartments = @json(\App\Model\Common\Department::getForSelect()).filter(val => val.company_id == DEFAULT_USER.company_id);
        $scope.availableParts = @json(\App\Model\Common\Part::getForSelect()).filter(val => arrayInclude($scope.availableDepartments.map(a => a.id), val.department_id));
        $scope.availableEmployees = EMPLOYEES.filter(val => val.company_id == DEFAULT_USER.company_id);
    } else if (permissions.is_department) {
        $scope.availableParts = @json(\App\Model\Common\Part::getForSelect()).filter(val => val.department_id == DEFAULT_USER.department_id);
        $scope.availableEmployees = EMPLOYEES.filter(val => val.department_id == DEFAULT_USER.department_id);
    } else if (permissions.is_part) {
        $scope.availableEmployees = EMPLOYEES.filter(val => val.part_id == DEFAULT_USER.part_id);
    }

    $scope.companies = $scope.availableCompanies;
    $scope.departments = $scope.availableDepartments;
    $scope.employees = $scope.availableEmployees;

    $scope.onChangeCompany = function() {
        $scope.departments = $scope.form.company_id
            ?  $scope.availableDepartments.filter(val => val.company_id == $scope.form.company_id)
            :  $scope.availableDepartments;
        $scope.form.department_id = '';
        $('#select-department').val('').select2();
        $scope.onChangeDepartment();
    }
    $scope.onChangeDepartment = function() {
        $scope.parts = $scope.availableParts;
        if ($scope.form.company_id) {
            $scope.parts = $scope.availableParts.filter(val => arrayInclude($scope.departments.map(a => a.id), val.department_id));
        }
        if ($scope.form.department_id) {
            $scope.parts = $scope.availableParts.filter(val => val.department_id == $scope.form.department_id);
        }
        $scope.onChangePart();
    }

    $scope.onChangePart = function() {
        $scope.employees = $scope.availableEmployees;
        if ($scope.form.company_id) {
            $scope.employees = $scope.availableEmployees.filter(val => val.company_id == $scope.form.company_id);
        }
        if ($scope.form.department_id) {
            $scope.employees = $scope.availableEmployees.filter(val => val.department_id == $scope.form.department_id)
        }
        $scope.form.brand_employee_id = '';
        $scope.form.buy_employee_id = '';
        $('#select-employee').val('').select2();
        $('#select-employee1').val('').select2();
    }






