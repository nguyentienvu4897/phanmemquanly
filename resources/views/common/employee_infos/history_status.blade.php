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
    Lịch sử trạng thái của {{ $employee_info->fullname }}
@endsection

@section('content')

    <div class="row" ng-controller="EmployeeHistory" ng-cloak>
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    <h5>Lịch sử thay đổi</h5>
                </div>

                <div class="card-block">
                    <div class="text-center">
                        <h4 ng-if="histories.length == 0">Chưa có dữ liệu</h4>
                    </div>
                    <div class="main-timeline" ng-if="histories.length > 0">
                        <div class="cd-timeline cd-container m-0 w-100">
                            <div class="cd-timeline-block" ng-repeat="item in histories track by $index">
                                <div class="cd-timeline-icon bg-primary">
                                    <div class="user-profile" title="<% item.employee_create.info.fullname %>">
                                        <img ng-src="<% getAvatar(item.employee_create) %>" width="45" height="45" alt="<% item.employee_create.info.fullname %>">
                                    </div>
                                </div>
                                <!-- cd-timeline-img -->
                                <div class="cd-timeline-content card_main">
                                    <div class="card-block">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle" style="width: 30%">Công ty</th>
                                                <th class="text-center v-align-middle" style="width: 20%">Ngày bắt đầu nghỉ</th>
                                                <th class="text-center v-align-middle" style="width: 20%">Ngày quay lại làm việc</th>
                                                <th class="text-center v-align-middle" style="width: 30%">Trạng thái</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>
                                                    <% item.company ? item.company.name : '' %>
                                                </td>
                                                <td>
                                                    <% getDate(item.leave_date) | date: 'dd/MM/yyyy' %>
                                                </td>
                                                <td>
                                                    <% getDate(item.return_date) | date: 'dd/MM/yyyy' %>
                                                </td>
                                                <td>
                                                    <% item.status == 1 ? 'đang làm việc' : 'đã nghỉ' %>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <span class="cd-date"><% getDate(item.created_at) | date: 'HH:mm dd/MM/yyyy' %></span>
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
        app.controller('EmployeeHistory', function ($scope, $http) {
            $scope.histories = @json($historyStatues);
            $scope.getDate = function(time) {
                return time ? new Date(time) : '';
            };

            $scope.getAvatar = function(user) {
                return user.image || user.info.image;
            }

            $scope.getStatus = function(status) {
                if(status == 1) {
                    return '<span class="bg-success status-span">đang làm việc</span>';
                } else {
                    return '<span class="bg-danger status-span">đã nghỉ</span>'
                }
            }

        })
    </script>
@endsection
