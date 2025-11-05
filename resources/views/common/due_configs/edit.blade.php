@extends('layouts.app')
@section('css')
<style>
	.group-name {
		font-weight: bold;
		margin-bottom: 10px;
		border-bottom: 1px solid #aaa;
		cursor: pointer;
		display: flex;
	}
	.permission-amount {
		padding: 1px 5px;
		background-color: #bbb;
		color: #fff;
		border-radius: 50%;
	}
	[data-toggle="collapse"] .fa:before {
		content: "\f106";
	}

	[data-toggle="collapse"].collapsed .fa:before {
		content: "\f107";
	}
</style>
@endsection
@section('title')
    Cấu hình chặn luồng hàng quá hạn
@endsection
@section('content')
<div ng-controller="Config">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết chặn <span class="text-danger">(*)</span></h4>
                    <button type="button" class="btn btn-sm btn-secondary ml-auto" ng-click="toggleCollapse()">
                        <% toggle ? 'Ẩn tất cả' : 'Hiện tất cả' %>
                    </button>
                </div>
                <div class="card-block">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.permissions">
                        <strong><% errors.permissions[0] %></strong>
                    </span>
                    <ul class="nav nav-tabs tabs nav-quotation">
                        <li class="nav-item" ng-repeat="(key, c) in companies">
                            <a class="nav-link" data-toggle="tab" href="#company_<% c.id %>"
                               role="tab" aria-expanded="false" ng-class="{'active': key == 0}">
                                <% c.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane" ng-repeat="c in companies track by $index" id="company_<% c.id %>" ng-class="{'active in': $index == 0}">
                            <div class="row d-flex flex-wrap">
                                <div class="col-md-<% col %>" ng-repeat="group in groups track by $index">
                                    <div ng-repeat="item in group track by $index">
                                        <div class="group-name collapsed" data-toggle="collapse" ng-class="{'text-success': getActive(id, groupRoles[item]) > 0}"
                                                data-target="#group-<% c.id %>-<% $parent.$index %>-<% $index %>" aria-expanded="true" aria-controls="group<% $index %>">
                                        <span>
                                            <% item %>
                                            <span ng-if="getActive(c.id, groupRoles[item]) > 0" class="permission-amount"><% getActive(c.id, groupRoles[item]) %></span>
                                        </span>
                                            <i class="fa ml-auto" aria-hidden="true"></i>
                                        </div>
                                        <div id="group-<% c.id %>-<% $parent.$index %>-<% $index %>" class="collapse show">
                                            <div class="group-item" ng-repeat="role in groupRoles[item] track by $index">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" id="checkbox-<% c.id %>-<% $parent.$parent.$index %>-<% $parent.$index %>-<% $index %>"
                                                               type="checkbox" ng-value="role.id" name="permissions[<% id %>][]" ng-checked="config_companies[c.id].includes(role.id)" ng-click="toggleSelected(c.id, role.id)">
                                                        <label class="border-checkbox-label" for="checkbox-<% c.id %>-<% $parent.$parent.$index %>-<% $parent.$index %>-<% $index %>">
                                                            <% role.display_name || role.name %>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>
                    <a href="/" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    app.controller('Config', function ($scope) {
        $scope.toggle = true;
        $scope.configs = @json($configs);
        $scope.companies = @json($companies);
        $scope.config_companies = @json($config_companies);
        $scope.groupRoles = $scope.configs.reduce(function(acc, cur) {
            if (!acc[cur.group]) acc[cur.group] = [];
            acc[cur.group].push(cur);
            return acc;
        }, {})

        $scope.getGroups = Object.keys($scope.groupRoles);

        $scope.submit = function() {
            $scope.loading = true;
            let data = {};
            data.config_companies = $scope.config_companies;

            $.ajax({
                type: 'POST',
                url: "{{ route('due_configs.update') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $scope.getActive = function(company_id, group) {
            if (!$scope.config_companies[company_id]) $scope.config_companies[company_id] = [];
            return group.filter((val) => $scope.config_companies[company_id].includes(val.id)).length;
        }

        $scope.toggleSelected = function(company_id, id) {
            var idx = $scope.config_companies[company_id].indexOf(id);
            if (idx > -1) $scope.config_companies[company_id].splice(idx, 1);
            else $scope.config_companies[company_id].push(id);
        }

        $scope.toggleCollapse = function() {
            if ($scope.toggle) $('.collapse').collapse('hide');
            else $('.collapse').collapse('show');
            $scope.toggle = !$scope.toggle;
        }

        function calculateLayout() {
            if (window.innerWidth >= 992) $scope.col = 4;
            else if (window.innerWidth >= 768) $scope.col = 6;
            else $scope.col = 12;

            var numCol = 12 / $scope.col;
            var amount = Math.ceil($scope.getGroups.length / numCol);
            var result = [];
            for (var i = 0; i < numCol; i++) {
                result.push($scope.getGroups.slice(amount * i, amount * (i + 1)));
            }
            $scope.groups = result;

            $scope.$applyAsync();
        }

        calculateLayout();

        window.onresize = function() {
            calculateLayout();
        }
    });
</script>
@endsection
