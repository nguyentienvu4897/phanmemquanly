$scope.searchEmpQuery = {
    role: "",
    keyword: "",
    type: typeof searchEmployeeType != 'undefined' ? searchEmployeeType : 0,
    level: typeof searchEmployeeLevel != 'undefined' ? searchEmployeeLevel : 0,
    ignore_yourself: typeof ignoreYourself != 'undefined' ? ignoreYourself : 0,
    search_company_id: typeof searchCompanyId != 'undefined' ? searchCompanyId : 0,
    employeePermisson: typeof searchEmployeePermission != 'undefined' ? searchEmployeePermission : '',
};

$scope.roles = @json(\App\Model\Common\Role::where('status', 1)->orderBy('created_at', 'desc')->get());

var searchEmployeeTable;
$scope.searchEmployeeModal = function(type = null) {
    $("#searchEmployee").modal('show');
    $scope.searchEmpQuery = {
        role: "",
        keyword: "",
        type: type ? type : (typeof searchEmployeeType != 'undefined' ? searchEmployeeType : 0),
        level: typeof searchEmployeeLevel != 'undefined' ? searchEmployeeLevel : 0,
        role_by_company_current: typeof role_by_company_current != 'undefined' ? role_by_company_current : false,
        ignore_yourself: typeof ignoreYourself != 'undefined' ? ignoreYourself : 0,
        search_company_id: typeof searchCompanyId != 'undefined' ? searchCompanyId : 0,
        employeePermisson: typeof searchEmployeePermission != 'undefined' ? searchEmployeePermission : '',
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
    })
    $scope.searchEmployee();

};

$scope.searchEmployee = function () {
    if (!searchEmployeeTable) {
        searchEmployeeTable = $('#search-employee-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchEmployee') !!}",
				data: function (d) {
					d.role = $scope.searchEmpQuery.role;
                    d.keyword = $scope.searchEmpQuery.keyword;
                    d.type = $scope.searchEmpQuery.type;
                    d.level = $scope.searchEmpQuery.level;
                    d.role_by_company_current = $scope.searchEmpQuery.role_by_company_current;
                    d.ignore_yourself = $scope.searchEmpQuery.ignore_yourself;
                    d.search_company_id = $scope.searchEmpQuery.search_company_id;
                    d.employeePermisson = $scope.searchEmpQuery.employeePermisson;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'code'},
                {data: 'name'},
                {
                    data: 'roles',
                    orderable: false,
                    render: function(data) {
                        if (!data) return '';
                        return data.map(function(role) { return role.display_name || role.name }).join(', ');
                    }
                },
                {
                    data: 'department_name',
                    orderable: false
                }
            ],
        });
    } else searchEmployeeTable.draw();
};

$('#search-employee-table tbody').on('click', 'tr', function () {
    var employee = searchEmployeeTable.row( this ).data();
    if (!employee) return;
    employee.type = $scope.searchEmpQuery.type;
    $scope.$broadcast('employeeApprove', employee);
    $("#searchEmployee").modal('hide');
});

$scope.getRoles = function(employee) {
    if (!employee.roles) return '';
    return employee.roles.map(function(role) { return role.display_name || role.name }).join(', ');
}
