@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #department_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Bộ phận: {{ $part->name }} - Danh mục Quy chế tính hoa hồng
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('parts') }}
@endsection
@section('content')
    <div class="row" ng-controller="Parts" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item active">
                            <a class="nav-link" data-toggle="tab" href="#danh_muc_quy_che_hoa_hong" role="tab" aria-expanded="false">
                                Danh mục quy chế hoa hồng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#quy_che_thuong_them_quy" role="tab" aria-expanded="false">
                                Quy chế thưởng thêm quý
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="danh_muc_quy_che_hoa_hong">
                            <div class="button-tool text-right">
                                <button data-toggle="modal" class="btn btn-info" ng-click="showCreateRegulation()">
                                    <i class="fa fa-plus"></i> Thêm mới
                                </button>
                            </div>
                            <table class="table table-hover table-condensed table-bordered table-head-border mt-3">
                                <thead>
                                <tr>
                                    <th rowspan="3">Điều kiện</th>
                                    <th rowspan="3">Theo tháng</th>
                                    <th rowspan="3">Sau khi quyết toán hoa hồng</th>
                                    <th rowspan="3">Điều kiện hưởng hoa hồng quý</th>
                                    <th rowspan="3">Tính chất hàng hóa</th>
                                    <th colspan="4">Tỷ lệ phân chia</th>
                                    <th rowspan="3">Người lập</th>
                                    <th rowspan="3">Ngày lập</th>
                                    <th rowspan="3">Người sửa</th>
                                    <th rowspan="3">Ngày sửa</th>
                                    <th colspan="3" rowspan="3"></th>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-center">Phòng thực hiện</td>
                                    <td rowspan="2" class="text-center">Phòng hỗ trợ</td>
                                </tr>
                                <tr>
                                    <th>Trưởng phòng</th>
                                    <th>Trưởng bộ phận</th>
                                    <th>Nhân viên</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat-start="data in regulations " class="text-bold">
                                    <td colspan="10" ng-if="data.type == 2"><h6>Dịch vụ</h6></td>
                                </tr>
                                <tr ng-repeat-start="d in data.items " class="text-bold">
                                    <td colspan="10" ng-if="data.type != 2"><h6><% getConditionSaleType(d.type) %></h6></td>
                                </tr>

                                <tr ng-repeat="regulation in d.items track by $index">
                                    <td><% getConditionCompareOperator(regulation) %></td>
                                    <td>
                                        <span ng-if="!regulation.change_approver">
                                            <% regulation.month_percent | my_number %>% x <% regulation.month_type == 1 ? 'Doanh số xuất hàng đã đặt cọc' : 'Thực thu đủ tiền' %>
                                        </span>
                                        <span ng-if="regulation.change_approver">Chuyển duyệt Ban giám đốc</span>
                                    </td>
                                    <td>
                                        <span ng-if="!regulation.change_approver"><% regulation.after_commission_percent | my_number %>% x Doanh số thực thu đã thu đủ tiền</span>
                                        <span ng-if="regulation.change_approver">Chuyển duyệt Ban giám đốc</span>
                                    </td>
                                    <td>
                                    <span ng-repeat="condition in regulation.conditions_commissions track by $index">
                                        - <% getConditionCommission(condition) %> <br>
                                    </span>
                                    </td>
                                    <td><% showProductTypes(regulation.product_types) %></td>
                                    <td class="text-center"><% regulation.department_percent | my_number %></td>
                                    <td class="text-center"><% regulation.part_percent | my_number %></td>
                                    <td class="text-center"><% regulation.employee_percent | my_number %></td>
                                    <td class="text-center"><% departments_support_commissions_percent | my_number %></td>
                                    <td class="text-center"><% regulation.employee_create.info.fullname %></td>
                                    <td class="text-center"><% regulation.created_at %></td>
                                    <td class="text-center"><% regulation.employee_update.info.fullname %></td>
                                    <td class="text-center"><% regulation.updated_at %></td>
                                    <td>
                                        <button type="button" class="btn btn-mini btn-primary edit" ng-click="showEditRegulation(regulation)"><i class="fa fa-pencil"></i></button>
                                    </td>
                                    <td>
                                        <a href="/admin/parts/{{$part->id}}/regulations/<% regulation.id %>/delete" class="btn btn-mini btn-danger delete"><i class="fa fa-trash-o"></i></a>
                                    </td>
                                </tr>
                                <tr ng-repeat-end class="text-bold"></tr>
                                <tr ng-repeat-end class="text-bold"></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="quy_che_thuong_them_quy">
                            <div class="row pt-2" ng-repeat="condition in conditions_quarter_bonus track by $index">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Tổng hoa hồng</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" style="border-top-right-radius: 0; border-bottom-right-radius: 0; border-right: 0">
                                                <select class="form-control" ng-model="condition.type_condition_from">
                                                    <option ng-value="1" ng-selected="condition.type_condition_from == 1">Lớn hơn</option>
                                                    <option ng-value="2" ng-selected="condition.type_condition_from == 2">Lớn hơn bằng</option>
                                                </select>
                                            </span>
                                            <input type="text" class="form-control" ng-model="condition.money_from" data-type="currency">
                                            <span class="input-group-text" style="border: none; border-radius: unset">
                                                <select class="form-control" ng-model="condition.type_condition_to">
                                                    <option ng-value="1" ng-selected="condition.type_condition_to == 1">Lớn hơn</option>
                                                    <option ng-value="2" ng-selected="condition.type_condition_to == 2">Lớn hơn bằng</option>
                                                </select>
                                            </span>
                                            <input type="text" class="form-control" ng-model="condition.money_to" data-type="currency">
                                            <span class="input-group-text" style="border-top-left-radius: 0; border-bottom-left-radius: 0; border-left: 0">VND</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Được hưởng (%)</label>
                                        <input class="form-control" only-number decimal-upto="2" ng-model="condition.percent">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger" ng-click="removeConditionQuarterBonus($index)">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-primary" ng-click="addConditionQuarterBonus()">
                                        <i class="fa fa-plus-circle"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="#" class="btn btn-primary btn-cons" ng-click="saveConditionQuarterBonus()">
                                    Lưu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.modals.regulationFormModal')
    </div>
@endsection
@section('script')
    <script>
        app.controller('Parts', function ($scope, $http) {
            $scope.loading = false;
            $scope.modalTitle = 'Thêm mới quy chế tính hoa hồng cho phòng ban';
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.price_types = price_types;

            $scope.form = {
                condition_type: '1',
                condition_sale_type: '1',
                condition_compare_operator: '1',
                condition_compare_type: 'net_price',
                condition_compare_value_start: 0,
                month_type: '1',
                after_commission_type: '1',
                conditions_commissions : []
            }
            $scope.regulations = @json($regulations);
            $scope.conditions_quarter_bonus = '{!! $part->conditions_quarter_bonus !!}';
            $scope.conditions_quarter_bonus = $scope.conditions_quarter_bonus ? JSON.parse($scope.conditions_quarter_bonus) : [];
            $scope.departments_support_commissions_percent = {{ $company->departments_support_commissions_percent ?: 0 }}

            $scope.addConditionCommission = function () {
                $scope.form.conditions_commissions.push({});
            }

            $scope.removeConditionCommission = function (index) {
                $scope.form.conditions_commissions.splice(index, 1);
            }

            $scope.addConditionQuarterBonus = function () {
                $scope.conditions_quarter_bonus.push({
                    type_condition_from: 1,
                    type_condition_to: 1
                });
            }

            $scope.removeConditionQuarterBonus = function (index) {
                $scope.conditions_quarter_bonus.splice(index, 1);
            }

            $scope.showCreateRegulation = function () {
                $scope.modalTitle = 'Thêm mới quy chế tính hoa hồng phòng ban';
                $scope.form = {
                    condition_type: '1',
                    condition_sale_type: '1',
                    condition_compare_operator: '1',
                    condition_compare_type: 'net_price',
                    condition_compare_value_start: 0,
                    month_type: '1',
                    after_commission_type: '1',
                    conditions_commissions : [],
                    product_types: []
                }
                setTimeout(() => {
                    $('.select2-in-modal').trigger('change');
                })
                $('#formRegulationModal').modal('show');
            }

            $scope.showEditRegulation = function (regulation) {
                $scope.modalTitle = 'Cập nhật quy chế tính hoa hồng phòng ban';
                $scope.form = angular.copy(regulation);
                if ($scope.form.product_types.length) {
                    $scope.form.product_types = $scope.form.product_types.map(i => i.product_type)
                }
                setTimeout(() => {
                    $('.select2-in-modal').trigger('change');
                })
                $scope.form.change_approver = !!$scope.form.change_approver;
                $('#formRegulationModal').modal('show');
            }

            $scope.saveRegulation = function () {
                $scope.errors = null;
                if (!$scope.loading) {
                    $scope.loading = true;
                    let url, method = 'POST';
                    if ($scope.form.id) {
                        url = '{{ route('partUpdateRegulation', ['id' => $part->id , 'regulationId' => 'regulationId']) }}';
                        url = url.replace('regulationId', $scope.form.id);
                        method = 'PUT';
                    } else {
                        url = '{{ route('partStoreRegulation', $part->id) }}';
                    }

                    $.ajax({
                        type: method,
                        url,
                        headers: {
                            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                        },
                        data: $scope.form,
                        success: function(response) {
                            if (response.success) {
                                $scope.regulations = response.data;
                                $('#formRegulationModal').modal('hide');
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
                }
            }

            $scope.getConditionCompareOperator = function (regulation) {
                const type = regulation.condition_compare_operator;
                const typeEnd = regulation.condition_compare_value_end_operator;
                const type2String = {
                    1: 'Trên',
                    2: 'Trên',
                    3: 'Bằng',
                    4: 'Dưới',
                    5: 'Dưới',
                }
                const type2OperatorStart = {
                    1: '>',
                    2: '>=',
                    3: ''
                }
                const type2OperatorStartReverse = {
                    4: '>=',
                    5: '>',
                }

                const type2OperatorEnd = {
                    1: '<=',
                    2: '<'
                }
                const start = parseFloat(regulation.condition_compare_value_start),
                    end = parseFloat(regulation.condition_compare_value_end);
                let operatorStart = '';
                if (type <= 3) {
                    operatorStart = type2OperatorStart[type]
                } else {
                    operatorStart = type2OperatorStartReverse[type]
                }
                return `${type2String[type]} giá net từ ${operatorStart}${removeZeros(start)} đến ${type2OperatorEnd[typeEnd]}${removeZeros(end)}%`
            }

            $scope.getConditionCommission = function (condition) {
                if (condition.from_day && condition.to_day) {
                    return `Thanh toán từ ${condition.from_day} đến ${condition.to_day} ngày - hưởng: ${condition.receive_percent}%`
                } else {
                    return `Thanh toán quá ${condition.from_day} ngày : ${condition.receive_percent}%`
                }
            }

            $scope.showProductTypes = function (product_types) {
                product_types = product_types.map(i => PRODUCT_TYPES.find(t => t.id === i.product_type)?.name)
                return product_types.join(', ')
            }

            $scope.getConditionSaleType = function (type) {
                // const type2String = {
                //     1: 'Bán lẻ',
                //     2: 'Đại lý cấp 1',
                //     3: 'Đại lý cấp 2',
                //     4: 'Đại lý cấp 3'
                // }
                // return type2String[type];
                return $scope.price_types.find(function(item) {
                    return item.id === type;
                }).name;
            }

            $scope.saveConditionQuarterBonus = function () {
                if (!$scope.loading) {
                    $.ajax({
                        type: 'put',
                        url: '{{ route('part.conditionQuarterBonus', ['id' => $part->id]) }}',
                        headers: {
                            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                        },
                        data: {conditions_quarter_bonus: JSON.stringify($scope.conditions_quarter_bonus)},
                        success: function(response) {
                            if (response.success) {
                                toastr.success('Cập nhật thành công!');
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
                }
            }
        })
    </script>
    @include('partials.confirm')
@endsection
