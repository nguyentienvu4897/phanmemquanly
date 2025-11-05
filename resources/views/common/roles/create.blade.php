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
@if (isset($_GET['copy']))
Sao chép chức vụ
@else
Thêm mới chức vụ
@endif
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('createRole') }}
@endsection
@section('content')
<div ng-controller="RoleCreate" ng-cloak>
	<form role="form" autocomplete="off" id="roleForm">
		@csrf
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h4>Chi tiết chức vụ</h4>
					</div>
					<div class="card-block">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Tên chức vụ</label>
									<span class="text-danger">(*)</span>
									<span class="help">VD: "Nhân viên kế toán"</span>
									<input class="form-control" ng-class="{'is-invalid': errors && errors.name}" name="name" type="text" ng-model="role.display_name">
									<span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
										<strong><% errors.name[0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="form-label">Vị trí sắp xếp</label>
									<i class="more-help fa fa-info tip" data-toggle="tooltip" title="" data-original-title="Thứ tự sắp xếp khi hiển thị. chức vụ có thứ tự nhỏ sẽ hiển thị phía trên"></i>
									<input class="form-control" ng-class="{'is-invalid': errors && errors.sort_order}" name="sort_order" type="number" ng-model="role.sort_order">
									<span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.sort_order">
										<strong><% errors.sort_order[0] %></strong>
									</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label class="form-label">Ghi chú</label>
									<textarea class="form-control" name="description" rows=5 ng-model="role.description"></textarea>
								</div>
							</div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Công ty</label>
                                    <select class="form-control select2 company-select" multiple name="company_ids[]"
                                            ng-model="company_ids">
                                        <option ng-repeat="c in companies track by $index" value="<% c.id %>"
                                                ng-selected="arrayInclude(company_ids, c.id)">
                                            <% c.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
						</div>
					</div>
				</div>

				<div class="card">
					<div class="card-header d-flex align-items-center">
						<h4>Chi tiết phân quyền <span class="text-danger">(*)</span></h4>
						<button type="button" class="btn btn-sm btn-secondary ml-auto" ng-click="toggleCollapse()">
							<% toggle ? 'Ẩn tất cả' : 'Hiện tất cả' %>
						</button>
					</div>
                    <div class="card-block">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.permissions">
							<strong><% errors.permissions[0] %></strong>
						</span>
                        <ul class="nav nav-tabs tabs nav-quotation">
                            <li class="nav-item" ng-repeat="(key, id) in company_ids">
                                <a class="nav-link" data-toggle="tab" href="#company_<% id %>"
                                   role="tab" aria-expanded="false" ng-class="{'active': key == 0}">
                                    <% getCompanyName(id) %>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane" ng-repeat="id in company_ids track by $index" id="company_<% id %>" ng-class="{'active in': $index == 0}">
                                <div class="row d-flex flex-wrap">
                                    <div class="col-md-<% col %>" ng-repeat="group in groups track by $index">
                                        <div ng-repeat="item in group track by $index">
                                            <div class="group-name collapsed" data-toggle="collapse" ng-class="{'text-success': getActive(id, groupRoles[item]) > 0}"
                                                 data-target="#group-<% id %>-<% $parent.$index %>-<% $index %>" aria-expanded="true" aria-controls="group<% $index %>">
										<span>
											<% item %>
											<span ng-if="getActive(id, groupRoles[item]) > 0" class="permission-amount"><% getActive(id, groupRoles[item]) %></span>
										</span>
                                                <i class="fa ml-auto" aria-hidden="true"></i>
                                            </div>
                                            <div id="group-<% id %>-<% $parent.$index %>-<% $index %>" class="collapse">
                                                <div class="group-item" ng-repeat="role in groupRoles[item] track by $index">
                                                    <div class="border-checkbox-section">
                                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                                            <input class="border-checkbox" id="checkbox-<% id %>-<% $parent.$parent.$index %>-<% $parent.$index %>-<% $index %>"
                                                                   type="checkbox" ng-value="role.id" name="permissions[<% id %>][]" ng-checked="rolePermissions[id].includes(role.id)" ng-click="toggleSelected(id, role.id)">
                                                            <label class="border-checkbox-label" for="checkbox-<% id %>-<% $parent.$parent.$index %>-<% $parent.$index %>-<% $index %>">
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
				</div>
			</div>
		</div>
		<hr>
		<div class="text-right">
			<button type="submit" class="btn btn-success btn-cons" ng-disabled="loading.submit">
				<i ng-if="!loading" class="fa fa-save"></i>
				<i ng-if="loading" class="fa fa-spin fa-spinner"></i>
				Lưu
			</button>
			<a href="{{ route('roleIndex') }}" class="btn btn-danger btn-cons">
				<i class="fa fa-remove"></i> Hủy
			</a>
		</div>
	</form>
</div>

@endsection

@section('script')
<script>
app.controller('RoleCreate', function ($scope, $http) {
	var roles = @json($permissions);
    $scope.companies = @json($companies);
	$scope.rolePermissions = [];
	$scope.company_ids = []

	$scope.groupRoles = roles.reduce(function(acc, cur) {
		if (!acc[cur.group]) acc[cur.group] = [];
		acc[cur.group].push(cur);
		return acc;
	}, {})

	$scope.getGroups = Object.keys($scope.groupRoles);

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('copy')) {
        $scope.copy_id = urlParams.get('copy')
    }
    getParentInfo();

    function getParentInfo() {
        if ($scope.copy_id) {
            if (!$scope.copy_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/roles/" + $scope.copy_id + "/copy",
                success: function(response) {
                    if (response.success) {
                        roles = response.permissions;
                        $scope.role = response.role;
                        $scope.companies = response.companies;
                        $scope.rolePermissions = response.rolePermissions;
	                    $scope.company_ids = response.company_ids;
                        $('.company-select').val($scope.company_ids).trigger('change');
                        toastr.success('Lấy dữ liệu thành công');
				        $scope.$apply();
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }

	$('#roleForm').submit(function (e) {
		e.preventDefault();
		var data = $('#roleForm').serialize();
		$scope.loading = true;
		$scope.$applyAsync();
		$.ajax({
			type: 'POST',
			url: "{!! route('roleStore') !!}",
			data: data,
			success: function(response) {
				if (response.success) {
					toastr.success(response.message);
					window.location.href = "{{ route('roleIndex') }}";
				} else {
					toastr.warning(response.message);
					$scope.errors = response.errors;
				}
			},
			error: function(e) {
				toastr.error('Đã có lỗi xảy ra');
			},
			complete: function() {
				$scope.loading = false;
				$scope.$applyAsync();
			}
		});
	})

    $scope.getActive = function(company_id, group) {
        if (!$scope.rolePermissions[company_id]) $scope.rolePermissions[company_id] = [];
        return group.filter((val) => $scope.rolePermissions[company_id].includes(val.id)).length;
    }

    $scope.getCompanyName = function (id) {
        let company = $scope.companies.find(c => c.id == id);
        return company ? company.name : 'N/A';
    }

    $scope.toggleSelected = function(company_id, id) {
        var idx = $scope.rolePermissions[company_id].indexOf(id);
        if (idx > -1) $scope.rolePermissions[company_id].splice(idx, 1);
        else $scope.rolePermissions[company_id].push(id);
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
