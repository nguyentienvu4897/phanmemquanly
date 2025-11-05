@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/timeline/style.css') }}">
    <style>
        .user-profile {
            padding: 0!important;
        }
        .user-profile img {
            border-radius: 100%;
        }
        .cd-container {
            max-width: unset!important;
        }
    </style>
@endsection
@section('title')
    Lịch sử cập nhật Danh mục Quy chế tính hoa hồng
@endsection

@section('breadcrumb')
    {!! Breadcrumbs::render('historyPro') !!}
@endsection

@section('content')

    <div class="row" ng-controller="RegulationHistory" ng-cloak>
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    <h5>Lịch sử thay đổi</h5>
                </div>

                <div class="card-block">
                    <div class="text-center">
                        <h4 ng-if="!histories || !histories.length">Chưa có dữ liệu</h4>
                    </div>
                    <div class="main-timeline" ng-if="histories && histories.length > 0">
                        <div class="cd-timeline cd-container m-0 w-100">
                            <div class="cd-timeline-block" ng-repeat="item in histories track by $index">
                                <div class="cd-timeline-icon bg-primary">
                                    <div class="user-profile">
                                        <img ng-if="!item.employee_create.info.image" src="{{ asset('images/default-avatar.png') }}" width="45" height="45" alt="" title="<% item.employee_create.info.fullname %>">
                                        <img ng-if="item.employee_create.info.image" src="<% item.employee_create.info.image %>" width="45" height="45" alt="" title="<% item.employee_create.info.fullname %>">
                                    </div>
                                </div>
                                <!-- cd-timeline-img -->
                                <div class="cd-timeline-content card_main">
                                    <div class="card-block">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">Tên trường sửa</th>
                                                <th class="text-center v-align-middle">Giá trị cũ</th>
                                                <th class="text-center v-align-middle">Giá trị mới</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="(key, row) in item.logs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td class="text-center"><% getNameColumn[key] || key %></td>
                                                <td ng-bind-html="trustAsHtml(row.value_before)"></td>
                                                <td ng-bind-html="trustAsHtml(row.value_after)"></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <span class="cd-date"><% getDate(item.created_at) | date: 'H:mm:s dd/MM/yyyy' %></span>
                                    <span class="cd-details"></span>
                                </div>
                                <!-- cd-timeline-content -->
                            </div>
                            <!-- cd-timeline-block -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        app.controller('RegulationHistory', function ($scope, $timeout, $sce) {
            $scope.histories = @json($histories);

            $scope.getNameColumn = {
                conditions: "Điều kiện",
                month_percent: "Theo tháng (Giá trị được hưởng)",
                month_type: "Theo tháng (Tính theo)",
                after_commission_percent: "Sau khi quyết toán hoa hồng (Giá trị được hưởng)",
                conditions_commissions: "Điều kiện hưởng hoa hồng quý",
                department_percent: "Tỷ lệ phân chia phòng thực hiện (Trưởng phòng)",
                part_percent: "Tỷ lệ phân chia phòng thực hiện (Trưởng bộ phận)",
                employee_percent: "Tỷ lệ phân chia phòng thực hiện (Nhân viên)",
                condition_type: "Điều kiện (Áp dụng cho)",
                change_approver: "Chuyển duyệt ban giám đốc",
                condition_sale_type: "Điều kiện (Hình thức bán)",
                product_types: "Điều kiện (Loại hàng hóa)",
                department_bonus_contract_percent: "Tỷ lệ phân chia thưởng thực hiện hợp đồng (Trưởng phòng)",
                part_bonus_contract_percent: "Tỷ lệ phân chia thưởng thực hiện hợp đồng (Trưởng bộ phận)",
                employee_bonus_contract_percent: "Tỷ lệ phân chia thưởng thực hiện hợp đồng (Nhân viên)",
                updated_by: "Người sửa",
                risk_fund_percent: "Quỹ phòng"
            }


            $scope.isNormal = function(key) {
                return !$scope.isHtml(key) && !$scope.isSpecial(key);
            }

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            };

            $scope.getNamePrice = getNamePrice;

            $scope.getDate = function(time) {
                return new Date(time);
            };

        });
    </script>
@endsection
