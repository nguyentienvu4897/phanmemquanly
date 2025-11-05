@extends('layouts.app')

@section('css')
<style>
	#incomes-list td {
		padding: 5px;
	}

	.avatar-holder {
		width: 150px;
		height: 150px;
		display: flex;
		align-items: center;
		justify-content: center;
		border: 1px solid #bbb;
		border-radius: 4px;
	}

	label[for="upload-avatar"] {
		cursor: pointer;
	}
</style>
@endsection
@section('title')
Cập nhật tài khoản người dùng
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('editEmployee') }}
@endsection
@section('content')
<div ng-controller="employeeEdit" ng-cloak>
	<form method="POST" role="form" autocomplete="off">
		@csrf
		<div class="row">
			{{-- Left col --}}
			<div class="col-md-3">
				<div class="card">
					<div class="card-header">
						<h4>Chọn hồ sơ nhân viên <span class="text-danger">(*)</span></h4>
						<div class="tools">
							<a href="javascript:;" class="collapse"></a>
						</div>
					</div>
					<div class="card-block">
						<div class="form-group">
							<label class="form-label">Hồ sơ</label>
							<i class="more-help fa fa-info tip" data-toggle="tooltip" title=""
								data-original-title="Chọn hồ sơ nhân viên gắn với tài khoản"></i>
							<select class="form-control select2"
								ng-class="{'is-invalid': errors && errors.employee_info_id}"
								ng-model="employee.employee_info_id" ng-change="chooseInfo()" disabled>
								<option value="">Chọn hồ sơ</option>
								<option ng-repeat="info in infos track by $index" ng-value="info.id"
									ng-selected="employee.employee_info_id == info.id">
									<% info.fullname + " - " + info.code  + " - " + info.email %>
								</option>
							</select>
							<span class="invalid-feedback d-block" role="alert"
								ng-if="errors && errors.employee_info_id">
								<strong><% errors.employee_info_id[0] %></strong>
							</span>
						</div>
						<div class="text-center" ng-if="loading_info">
							<i class="fa fa-spin fa-spinner"></i>
							Đang tải thông tin hồ sơ
						</div>
						<div ng-if="!loading_info && !info[employee.employee_info_id]" class="intro_employ">
							Chưa chọn hồ sơ
						</div>
						<div ng-if="!loading_info && info[employee.employee_info_id]" class="intro_employ">
							<div class="row">
								<div class="col-md-4">
									<img ng-src="<% info[employee.employee_info_id].image %>" class="employee-image">
								</div>
								<div class="col-md-8">
									<div class="d-flex">
										<div>Tên nhân viên:</div>
										<div class="ml-auto"><% info[employee.employee_info_id].fullname %></div>
									</div>
									<div class="d-flex">
										<div>Mã nhân viên:</div>
										<div class="ml-auto"><% info[employee.employee_info_id].code %></div>
									</div>
									<div class="d-flex">
										<div>Email:</div>
										<div class="ml-auto"><% info[employee.employee_info_id].email %></div>
									</div>
									<div class="d-flex">
										<div>CMT:</div>
										<div class="ml-auto"><% info[employee.employee_info_id].id_card %></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
                <div class="card">
                    <div class="card-header">
                        <h4>Ảnh Avata</h4>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"></a>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label for="upload-avatar" title="Click để đổi ảnh đại diện">
                                <div ng-if="!employee.image" class="avatar-holder">
                                    <i class="fa fa-user fa-3x" aria-hidden="true"></i>
                                </div>
                                <img ng-if="employee.image" ng-src="<% employee.image %>" width="150" height="150">
                            </label>
                            <input class="form-control d-none" type="file" id="upload-avatar" accept="image/*">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.image">
								<strong><% errors.image[0] %></strong>
							</span>
                        </div>
                    </div>
                </div>

			</div>
			{{-- Right Col --}}
			<div class="col-md-9">
                <div class="card" ng-repeat="data_by_company in employee.data_by_companies track by $index">
                    <div class="card-header d-flex">
                        <h4><% getCompanyName(data_by_company.company_id) %></h4>
                        <div class="tools ml-auto">
                            <button class="btn btn-danger" ng-click="removeCompany($index)">
                                <i class="fa fa-remove"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <span class="text-danger">(*)</span>
                            <select ng-model="data_by_company.company_id" class="select2-dynamic form-control"
                                    ng-disabled="data_by_company.disabled"
                                    ng-change="changeCompany($index)">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="company in data_by_company.companiesAvailable" ng-value="company.id"
                                        ng-selected="data_by_company.company_id == company.id">
                                    <% company.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['data_by_companies.'+$index+'.company_id']">
                                <strong><% errors['data_by_companies.'+$index+'.company_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <div ui-sortable="sortableOptions" ng-model="data_by_company.roles">
                                <div class="row mb-10" ng-repeat="role in data_by_company.roles track by $index">
                                    <div class="col-md-3"><label class="form-label">Chức vụ</label></div>
                                    <div class="col-md-7">
                                        <select class="form-control select2-dynamic" ng-model="role.id">
                                            <option ng-repeat="item in rolesByCompany[data_by_company.company_id]" ng-value="item.id"
                                                    ng-selected="item.id == role.id">
                                                <% item.display_name || item.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors['data_by_companies.'+$parent.$index+'.roles']">
                                            <strong><% errors['data_by_companies.'+$parent.$index+'.roles'][0] %></strong>
                                        </span>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger h-100" ng-click="removeRole(data_by_company.company_id, $index)"><i
                                                class="fa fa-remove"></i></button>
                                    </div>
                                    <div class="col-md-1 drag-handle d-flex align-items-center">
                                        <i class="fa fa-bars" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary btn-mini mb-10" type="button" ng-click="addRole($index)">
                                <i class="fa fa-plus"></i> Thêm chức vụ
                            </button>
                            <table
                                class="table table-hover table-condensed table-bordered table-head-border margin-bottom-10"
                                ng-if="data_by_company.roles.length">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chức vụ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="role in data_by_company.roles track by $index" ng-if="role.id">
                                    <td class="v-align-middle"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <% findRole(role).display_name || findRole(role).name %></td>
                                </tr>
                                <tr ng-if="isEmptyRoles(data_by_company.company_id)">
                                    <td class="v-align-middle" colspan="2">Chưa có chức vụ</td>
                                </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['data_by_companies.'+$index+'.roles']">
                                <strong><% errors['data_by_companies.'+$index+'.roles'][0] %></strong>
                            </span>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label class="form-label">Quản lý các phòng:</label>
                            <select class="form-control select2 select2-<% $index %>" multiple
                                    ng-model="data_by_company.departments">
                                <option ng-repeat="d in departments track by $index" value="<% d.id %>"
                                        ng-selected="arrayInclude(data_by_company.departments, d.id)">
                                    <% d.code %> - <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['data_by_companies.'+$index+'.departments'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quản lý các bộ phận:</label>
                            <select class="form-control select2 select2-<% $index %>" multiple
                                    ng-model="data_by_company.parts">
                                <option ng-repeat="d in parts track by $index" value="<% d.id %>"
                                        ng-selected="arrayInclude(data_by_company.parts, d.id)">
                                    <% d.department.code %> - <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['data_by_companies.'+$index+'.parts'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary btn-mini mb-10" type="button" ng-click="addCompany()">
                    <i class="fa fa-plus"></i> Thêm công ty
                </button>

			</div>
		</div>
		<hr>
		<div class="text-right">
			<button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
				<i ng-if="!loading" class="fa fa-save"></i>
				<i ng-if="loading" class="fa fa-spin fa-spinner"></i>
				Lưu
			</button>
			<a href="{{ route('employeeIndex') }}" class="btn btn-danger btn-cons">
				<i class="fa fa-remove"></i> Hủy
			</a>
		</div>
	</form>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script>
	$(document).ready(function() {
		$(".show-pasword").on("click", function() {
			var input = $(this).closest(".form-group").find("input");
			if ($(input).attr("type") == "password") $(input).attr("type", "text");
			else $(input).attr("type", "password")
		})
	})
</script>
<script>
	app.controller('employeeEdit', function ($scope, $http) {
		$scope.employee = @json($employee);
		$scope.employee._token = CSRF_TOKEN;
        if (!$scope.employee.limit_export_debt) $scope.employee.limit_export_debt = 0;
		if (!$scope.employee.employee_info_id) $scope.employee.employee_info_id = "";
        $scope.employee = {...$scope.employee, limit_export_debt: $scope.employee.limit_export_debt.toLocaleString('en')}
		$scope.employee.departments = $scope.employee.departments.map(val => val.id);
		$scope.employee.parts = $scope.employee.parts.map(val => val.id);
		$scope.departments = @json(\App\Model\Common\Department::getForSelect());
		$scope.parts = @json(\App\Model\Common\Part::getForSelect());
		$scope.roles = @json($roles);
		$scope.infos = @json($infos);
		$scope.info = {};
        $scope.companies = @json($companies);
        $scope.rolesByCompany = {};
        $scope.companies.forEach(c => $scope.rolesByCompany[c.id] = []);
        $scope.roles.forEach(r => {
            r.company_ids.forEach(company_id => {
                $scope.rolesByCompany[company_id].push(r);
            })
        })

        $scope.companiesAvailable = (company_id) => {
            let used = $scope.employee.data_by_companies.map(i => i.company_id);
            let companies = $scope.companies.filter(val => !arrayInclude(used, val.id));
            if (company_id) {
                const company = $scope.companies.find(c => c.id == company_id);
                companies.unshift(company)
            }
            return companies;
        }

        $scope.employee.data_by_companies = @json($data_by_companies);
        $scope.employee.data_by_companies.forEach((data_by_company, idx) => {
            $scope.employee.data_by_companies[idx].disabled = true;
            $scope.employee.data_by_companies[idx].companiesAvailable = $scope.companiesAvailable(data_by_company.company_id);
        })

		$scope.sortableOptions = {
			handle: '> .drag-handle',
			update: function() {
				setTimeout(() => {
					$('.select2-dynamic').trigger('change');
				})
			}
		};
		$scope.arrayInclude = arrayInclude;

		$scope.chooseInfo = function() {
			if ($scope.employee.employee_info_id && !$scope.info[$scope.employee.employee_info_id]) {
				$scope.loading_info = true;
				var url = "/admin/employee_infos/" + $scope.employee.employee_info_id + "/basic";
				$.get(url, function(response) {
					if (response.success) {
						$scope.info[$scope.employee.employee_info_id] = response.data;
						$scope.loading_info = false;
						$scope.$apply();
					}
				});
			}
		}

		$scope.chooseInfo();

		$scope.addRole = function(idx) {
			$scope.employee.data_by_companies[idx].roles.push({});
            setTimeout(() => {
                $('.select2-dynamic').trigger('change');
            })
		}

		$scope.removeRole = function(company_id, $index) {
            const idx = $scope.employee.data_by_companies.findIndex(c => c.company_id == company_id);
			$scope.employee.data_by_companies[idx].roles.splice($index, 1);
		}

		$scope.findRole = function(role) {
			return $scope.roles.find(function(val) { return role.id == val.id });
		}

		$scope.isEmptyRoles = function(company_id) {
		    const data_by_company = $scope.employee.data_by_companies.find(c => c.company_id == company_id);
			return data_by_company.roles.every(function(role) { return !role.id; })
		}

        $scope.getCompanyName = function (id) {
            let company = $scope.companies.find(c => c.id == id);
            return company ? company.name : 'Vui lòng chọn công ty';
        }

        $scope.changeCompany = function (idx) {
		    const company_id = parseInt($scope.employee.data_by_companies[idx].company_id)
            $scope.employee.data_by_companies[idx].disabled = false;
            setTimeout(() => {
                $('.select2-dynamic').trigger('change');
            })
        }

        $scope.removeCompany = function (idx) {
            $scope.employee.data_by_companies.splice(idx, 1);
        }

        $scope.addCompany = function () {
            $scope.employee.data_by_companies.push(
                {
                    company_id: null,
                    roles: [],
                    departments: [],
                    parts: [],
                    companiesAvailable: $scope.companiesAvailable()
                }
            )
            setTimeout(() => {
                reinitSelect2('.select2-' + ($scope.employee.data_by_companies.length - 1).toString())
            }, 100)
        }
		$scope.submit = function() {
			var url = "{{ route('employeeUpdate', $employee->id) }}";
			$scope.loading = true;
            let data = {...$scope.employee};
            data = {...data, limit_export_debt : parseNumberString($scope.employee.limit_export_debt)}
			$.ajax({
				url: url,
				type: 'PUT',
				data: data,
				success: function(response) {
					if (response.success) {
						window.location.href = "{{ route('employeeIndex') }}";
						toastr.success(response.message);
					} else {
						$scope.errors = response.errors;
						toastr.warning(response.message);
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading = false;
					$scope.$apply();
				}
			});
		}

		$(document).on('change', "#upload-avatar", function() {
			if (this.files && this.files[0]) {
				var url = "{{ route('uploadEmployeeImg') }}";
				var data = new FormData();
				data.append('_token', CSRF_TOKEN);
				data.append('file[]', this.files[0]);
				$scope.image_loading = true;
				$.ajax({
					url: url,
					dataType: 'text',
					cache: false,
					contentType: false,
					processData: false,
					data: data,
					type: 'post',
					success: function (res) {
						res = JSON.parse(res);
						if (res.success) {
							$scope.employee.image = res.data.pop();
							$scope.image_loading = false;
							$scope.$apply();
						}
					}
				});
			}
		})
	});
</script>

@endsection
