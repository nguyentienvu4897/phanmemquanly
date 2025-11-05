@extends('layouts.app')

@section('css')
    <style>
        #incomes-list td {
            padding: 5px;
        }
        .form-control, .select2-container {
            height: calc(2rem + 2px)!important;
        }
    </style>
@endsection
@section('title')
    Chi tiết nhân viên
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editEmployeeInfo') }}
@endsection
@section('content')
    <div ng-controller="employeeEdit" ng-cloak>
        <form method="POST" role="form" autocomplete="off">
            @csrf
            @include('common.employee_infos.form')
        </form>
        @include('common.employee_infos.modal-major')
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        app.controller('employeeEdit', function ($scope, $http) {
            $scope.employee = @json($employee_info);
            $scope.employee._token = CSRF_TOKEN;
            $scope.employee.incomes = @json($employee_info->employee_incomes);
            $scope.employee.family_members = @json($employee_info->family_members);
            $scope.employee.workProgress = @json($employee_info->workProgress);
            $scope.employee.is_contract = !!Number($scope.employee.is_contract);
            $scope.employee.is_trial = !!Number($scope.employee.is_trial);
            $scope.companies = @json($companies);
            $scope.departments = @json($departments);
            $scope.parts = @json($parts);
            $scope.teams = @json($teams);
            $scope.majors = @json($majors);
            $scope.employee_positions = @json($employee_positions);
            $scope.work_positions = @json($work_positions);
            $scope.createMajor = {};
            $scope.mode = 'show';

            $scope.month_worked_company = '_';
            // tháng làm việc tại cty

            // watch ngày ký hđ chính thức
            $scope.$watch('employee.sign_official_contract_date', function () {
                if($scope.employee.is_trial) {
                    time = new Date($scope.employee.trial_start_date).getTime();
                } else {
                    time = new Date($scope.employee.sign_official_contract_date).getTime();
                }
                var now = Date.now();
                var diff = now - time;

                $scope.month_worked_company = Math.floor(diff / 2592000000);
            })

            $scope.$watch('employee.trial_start_date', function () {
                time = new Date($scope.employee.trial_start_date).getTime();
                var now = Date.now();
                var diff = now - time;
                $scope.month_worked_company =  Math.floor(diff / 2592000000);
            })

            $scope.$watch('employee.is_trial', function () {
                // nếu là thử việc, tính từ ngày bắt đầu nghỉ việc, ngc lại tính theo ngày ký hd chính thức
                if($scope.employee.is_trial) {
                    time = new Date($scope.employee.trial_start_date).getTime();
                } else {
                    time = new Date($scope.employee.sign_official_contract_date).getTime();
                }
                var now = Date.now();
                var diff = now - time;

                $scope.month_worked_company =  Math.floor(diff / 2592000000);
            })

            // tháng làm việc chính thức
            $scope.month_worked_real = function (sign_official_contract_date) {
                if(! sign_official_contract_date) return '_';

                time = new Date(sign_official_contract_date).getTime();
                var now = Date.now();
                var diff = now - time;

                return Math.floor(diff / 2592000000);
            };

            // tháng thâm niên tính lương
            $scope.seniority_caculate_salary = function (sign_official_contract_date, month_punish_discipline) {
                if(! sign_official_contract_date) return '_';

                time = new Date(sign_official_contract_date).getTime();
                var now = Date.now();
                var diff = now - time ;

                return Math.floor(diff / 2592000000) - month_punish_discipline;
            };


            $scope.reloadVacationStartDate = function (employee) {
                if(employee.vacation_start_date_type == 1) {
                    $scope.employee.vacation_start_date = null;
                }
            }

            $scope.reloadInsuranceStartDateType = function (employee) {
                if(employee.insurance_start_date_type == 1) {
                    $scope.employee.insurance_start_date = null;
                }
            }


            $scope.employee.incomes.forEach(function(income) {
                income.salary_coefficient = Number(income.salary_coefficient);
            })

            $scope.availabeDepartments = function() {
                if (!$scope.employee.company_id) return [];
                return $scope.departments.filter(function(val) {return val.company_id == $scope.employee.company_id});
            }

            $scope.availabeParts = function() {
                if (!$scope.employee.department_id) return [];
                return $scope.parts.filter(function(part) {return part.department_id == $scope.employee.department_id});
            }

            $scope.availabeTeams = function() {
                if (!$scope.employee.part_id || !$scope.employee.department_id) return [];
                return $scope.teams.filter(function(team) {return team.part_id == $scope.employee.part_id});
            }

            $scope.changeCompany = function() {
                if (!$scope.availabeDepartments().find(val => val.id == $scope.employee.department_id)) $scope.employee.department_id = "";
                if (!$scope.availabeParts().find(part => part.id == $scope.employee.part_id)) $scope.employee.part_id = "";
                if (!$scope.availabeTeams().find(team => team.id == $scope.employee.team_id)) $scope.employee.team_id = "";
            }

            $scope.changeDepartment = function() {
                if (!$scope.availabeParts().find(part => part.id == $scope.employee.part_id)) $scope.employee.part_id = "";
                if (!$scope.availabeTeams().find(team => team.id == $scope.employee.team_id)) $scope.employee.team_id = "";
            }

            $scope.changePart = function() {
                if (!$scope.availabeTeams().find(team => team.id == $scope.employee.team_id)) $scope.employee.team_id = "";
            }

            $scope.addIncome = function() {
                $scope.employee.incomes.push({});
            }

            $scope.removeIncome = function($index) {
                $scope.employee.incomes.splice($index, 1);
            }

            $scope.addMember = function() {
                $scope.employee.family_members.push({});
            }

            $scope.removeMember = function($index) {
                $scope.employee.family_members.splice($index, 1);
            }

            $scope.addWorkProgress = function() {
                $scope.employee.workProgress.push({});
            }

            $scope.removeWorkProgress  = function($index) {
                $scope.employee.workProgress.splice($index, 1);
            }

            $scope.submit = function() {
                let data = {...$scope.employee};
                data.job_application_file = null;
                data.curriculum_vitae_file = null;
                data.birth_certificate_file = null;
                data.health_certification_file = null;
                data.diplomas_file = null;
                data.identity_card_file = null;
                data.registration_book_file = null;
                data.certificate_of_no_criminal_record_file = null;
                data = jsonToFormData(data);
                let job_application_file = $('#job_application_file').get(0).files[0];
                if (job_application_file) data.append('job_application_file', job_application_file);
                let curriculum_vitae_file = $('#curriculum_vitae_file').get(0).files[0];
                if (curriculum_vitae_file) data.append('curriculum_vitae_file', curriculum_vitae_file);
                let birth_certificate_file = $('#birth_certificate_file').get(0).files[0];
                if (birth_certificate_file) data.append('birth_certificate_file', birth_certificate_file);
                let health_certification_file = $('#health_certification_file').get(0).files[0];
                if (health_certification_file) data.append('health_certification_file', health_certification_file);
                let diplomas_file = $('#diplomas_file').get(0).files[0];
                if (diplomas_file) data.append('diplomas_file', diplomas_file);
                let identity_card_file = $('#identity_card_file').get(0).files[0];
                if (identity_card_file) data.append('identity_card_file', identity_card_file);
                let registration_book_file = $('#registration_book_file').get(0).files[0];
                if (registration_book_file) data.append('registration_book_file', registration_book_file);
                let certificate_of_no_criminal_record_file = $('#certificate_of_no_criminal_record_file').get(0).files[0];
                if (certificate_of_no_criminal_record_file) data.append('certificate_of_no_criminal_record_file', certificate_of_no_criminal_record_file);
                var url = "{{ route('employeeInfoUpdate', $employee_info->id) }}";
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('employeeInfoIndex') }}";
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

            $scope.calculateSalary = function(income) {
                if (income.salary_coefficient && income.regional_minimum) income.base_salary = income.salary_coefficient * income.regional_minimum;
                else income.base_salary = null;
            }

            $scope.calculateCompanyCost = function(income) {
                return +(income.base_salary || 0) +
                    +(income.fuel_allowance || 0) +
                    +(income.phone_allowance || 0) +
                    +(income.toxic_allowance || 0) +
                    +(income.house_allowance || 0) +
                    +(income.foreign_language_allowance || 0) +
                    +(income.other_allowance || 0);
            }

            $scope.calculateTotalCost = function(income) {
                return $scope.calculateCompanyCost(income) + +(income.advance_bonus || 0);
            }

            $(document).on('change', ".date", function() {
                if (this.dataset.model) {
                    var path = this.dataset.model.split(".");
                    if (path.length > 1) {
                        var object = $scope.employee;
                        for (var i = 0; i < path.length - 1; i++) {
                            object = object[path[i]];
                        }
                        object[path[path.length - 1]] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : '';
                    } else {
                        $scope.employee[this.dataset.model] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : '';
                    }
                }
            })

            $(document).on('change', ".select2", function() {
                if (this.dataset.model) {
                    var path = this.dataset.model.split(".");
                    if (path.length > 1) {
                        var object = $scope.employee;
                        for (var i = 0; i < path.length - 1; i++) {
                            object = object[path[i]];
                        }
                        object[path[path.length - 1]] = this.value;
                    } else {
                        $scope.employee[this.dataset.model] = this.value;
                    }
                }
            })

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

            $('.select2').each(function() {
                if (this.dataset.model) {
                    var path = this.dataset.model.split(".");
                    if (path.length > 1) {
                        var object = $scope.employee;
                        for (var i = 0; i < path.length - 1; i++) {
                            object = object[path[i]];
                        }
                        if (!object[path[path.length - 1]]) object[path[path.length - 1]] = "";
                        this.value = object[path[path.length - 1]];
                    } else {
                        if (!$scope.employee[this.dataset.model]) $scope.employee[this.dataset.model] = "";
                        this.value = $scope.employee[this.dataset.model];
                    }
                }
            })

            angular.element(document).ready(function () {
                $('.date').each(function() {
                    if (this.dataset.model) {
                        var path = this.dataset.model.split(".");
                        if (path.length > 1) {
                            var object = $scope.employee;
                            for (var i = 0; i < path.length - 1; i++) {
                                object = object[path[i]];
                            }
                            if (object[path[path.length - 1]]) {
                                this.value = moment(object[path[path.length - 1]], "YYYY-MM-DD").format("DD/MM/YYYY");
                            }
                        } else {
                            if ($scope.employee[this.dataset.model]) {
                                this.value = moment($scope.employee[this.dataset.model], "YYYY-MM-DD").format("DD/MM/YYYY");
                            }
                        }
                    }
                })
            });
            @include('common.employee_infos.quick-major')

                $scope.districts_residence = {
                [$scope.employee.province_id_residence]: @json($districts_residence)
            };
            $scope.wards_residence = {
                [$scope.employee.district_id_residence]: @json($wards_residence)
            };

            $scope.districts_address = {
                [$scope.employee.province_id_address]: @json($districts_address)
            };
            $scope.wards_address = {
                [$scope.employee.district_id_address]: @json($wards_address)
            };

            @include('common.employee_infos.locationJs')


        });
    </script>

@endsection
