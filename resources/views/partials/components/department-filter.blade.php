angular.module("App")
.directive('departmentFilter', function() {
    'use strict';

    return {
        restrict: 'E',
        scope: {
            filter: '='
        },
        link: function(scope) {
            scope.data = {
                departments: @json(\App\Model\Common\Department::getForSelect()),
                companies: @json(\App\Model\Common\Company::getForSelect())
            }

            scope.getDepartments = function() {
                if (!scope.filter.company) return scope.data.departments;
                return scope.data.departments.filter(e => e.company_id == scope.filter.company);
            }

            scope.resetDepartment = function() {
                scope.filter.department = '';
            }
        },
        template: `
            <div class="row">
                @if (Auth::user()->isRole('Tổng giám đốc'))
                <div class="col-md-6">
                    <select class="form-control select2 mb-1" ng-model="filter.company" ng-change="resetDepartment()">
                        <option value=''>Công ty</option>
                        <option ng-repeat="d in data.companies" ng-value="d.id"><% d.name %></option>
                    </select>
                </div>
                @endIf
                @if (Auth::user()->isRole('Giám đốc'))
                <div class="col-md-6">
                    <select class="form-control select2 mb-1" ng-model="filter.department">
                        <option value=''>Phòng ban</option>
                        <option ng-repeat="d in getDepartments()" ng-value="d.id"><% d.name %></option>
                    </select>
                </div>
                @endIf
            </div>
        `
    };
});
