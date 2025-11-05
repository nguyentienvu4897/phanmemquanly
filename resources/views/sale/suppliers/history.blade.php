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
    Lịch sử cập nhật thông tin nhà cung cấp
@endsection

@section('content')

    <div class="row" ng-controller="SupplierHistory" ng-cloak>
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
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">Tên trường sửa</th>
                                                <th class="text-center v-align-middle">Giá trị cũ</th>
                                                <th class="text-center v-align-middle">Giá trị mới</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="row in item.histories track by $index">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% rowName[row.table_name][row.column_name] %></td>
                                                <td>
                                                    <div ng-if="checkContact(row)">
                                                        <div ng-repeat="value_item in row.old_value track by $index">
                                                            <div style="color: blue;"><b>Người liên hệ <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Họ tên:</b> <% value_item.fullname %></li>
                                                                <li><b>CMT:</b> <% value_item.identity_card_number %></li>
                                                                <li><b>Email:</b> <% value_item.email %></li>
                                                                <li><b>Chức vụ:</b> <% value_item.role %></li>
                                                                <li><b>Sinh nhật:</b> <% value_item.date_of_birth %></li>
                                                                <li><b>Số điện thoại:</b> <% value_item.phones %></li>
                                                                <li><b>Tài khoản cá nhân:</b> <% value_item.account_number %></li>
                                                                <li><b>Ngân hàng:</b> <% value_item.bank_name %></li>
                                                                <li><b>Tỉnh/Thành phố:</b> <% value_item.bank_province_id %></li>
                                                                <li><b>Chi nhánh:</b> <% value_item.bank_branch %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="checkBanks(row) || checkBanksMiddle(row)">
                                                        <div ng-repeat="value_item in row.old_value track by $index">
                                                            <div style="color: blue;"><b>Ngân hàng <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Số tài khoản:</b> <% value_item.account_number %></li>
                                                                <li><b>Chủ tài khoản:</b> <% value_item.account_name %></li>
                                                                <li><b>Ngân hàng:</b> <% value_item.bank_name %></li>
                                                                <li><b>Địa chỉ:</b> <% value_item.address %></li>
                                                                <li><b>Swift Code:</b> <% value_item.swift_code %></li>
                                                                <li><b>BIC Code:</b> <% value_item.bic_code %></li>
                                                                <li><b>IBAN Number:</b> <% value_item.iban %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="checkDeputy(row)">
                                                        <div ng-repeat="value_item in row.old_value track by $index">
                                                            <div style="color: blue;"><b>Người đại diện <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Họ tên:</b> <% value_item.name %></li>
                                                                <li><b>Chức vụ:</b> <% value_item.role %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="!checkContact(row) && !checkDeputy(row) && !checkDelivery(row) && !checkBanks(row) &&!checkBanksMiddle(row) ">
                                                        <% row.old_value %>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div ng-if="checkContact(row)">
                                                        <div ng-repeat="value_item in row.new_value track by $index">
                                                            <div style="color: blue;"><b>Người liên hệ <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Họ tên:</b> <% value_item.fullname %></li>
                                                                <li><b>CMT:</b> <% value_item.identity_card_number %></li>
                                                                <li><b>Email:</b> <% value_item.email %></li>
                                                                <li><b>Chức vụ:</b> <% value_item.role %></li>
                                                                <li><b>Sinh nhật:</b> <% value_item.date_of_birth %></li>
                                                                <li><b>Số điện thoại:</b> <% value_item.phones %></li>
                                                                <li><b>Tài khoản cá nhân:</b> <% value_item.account_number %></li>
                                                                <li><b>Ngân hàng:</b> <% value_item.bank_name %></li>
                                                                <li><b>Tỉnh/Thành phố:</b> <% value_item.bank_province_id %></li>
                                                                <li><b>Chi nhánh:</b> <% value_item.bank_branch %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="checkDeputy(row)">
                                                        <div ng-repeat="value_item in row.new_value track by $index">
                                                            <div style="color: blue;"><b>Người đại diện <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Họ tên:</b> <% value_item.name %></li>
                                                                <li><b>Chức vụ:</b> <% value_item.role %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="checkBanks(row) || checkBanksMiddle(row)">
                                                        <div ng-repeat="value_item in row.new_value track by $index">
                                                            <div style="color: blue;"><b>Ngân hàng <% $index + 1 %></b></div>
                                                            <ul>
                                                                <li><b>Số tài khoản:</b> <% value_item.account_number %></li>
                                                                <li><b>Chủ tài khoản:</b> <% value_item.account_name %></li>
                                                                <li><b>Ngân hàng:</b> <% value_item.bank_name %></li>
                                                                <li><b>Địa chỉ:</b> <% value_item.address %></li>
                                                                <li><b>Swift Code:</b> <% value_item.swift_code %></li>
                                                                <li><b>BIC Code:</b> <% value_item.bic_code %></li>
                                                                <li><b>IBAN Number:</b> <% value_item.iban %></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div ng-if="!checkContact(row) && !checkDeputy(row) && !checkDelivery(row) && !checkBanks(row) && !checkBanksMiddle(row)">
                                                        <% row.new_value %>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="button-tool pb-2 text-right">
                                            <a href="/admin/suppliers/<% item.id %>/version" class="btn btn-info">
                                                <i class="fa fa-history"></i> Xem phiên bản</a>
                                        </div>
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
    app.controller('SupplierHistory', function ($scope, $http) {
        $scope.histories = @json($supplierVersion);

        $scope.checkContact = function(history) {
            return history.table_name == 'supplier_contacts';
        };

        $scope.checkDeputy = function(history) {
            return history.table_name == 'supplier_deputies';
        };

        $scope.checkBanks = function(history) {
            return history.table_name == 'supplier_banks';
        }

        $scope.checkBanksMiddle = function(history) {
            return history.table_name == 'supplier_banks_middle';
        }

        function getData(value) {
            if(value) return JSON.parse(value);
            else return [];
        };

        $scope.histories.forEach(function(history) {
            history.histories.forEach(function(el, index) {
                if ($scope.checkContact(el) || $scope.checkDeputy(el) || $scope.checkBanks(el) || $scope.checkBanksMiddle(el)) {
                    el.old_value = getData(el.old_value);
                    el.new_value = getData(el.new_value);
                }
            })
        });

        $scope.getAddress = function(place) {
            return (place.apartment_number ? place.apartment_number + ", " : "") +
            (place.hamlet ? place.hamlet + ", " : "") +
            (place.ward ? place.ward + ", " : "") +
            (place.district ? place.district + ", " : "") +
            (place.province ? place.province + ", " : "") +
            (place.nation ? place.nation : "")
        }

        $scope.getAvatar = function(user) {
            return user.image || user.info.image;
        }

        $scope.getDate = function(time) {
            return new Date(time);
        };

        $scope.rowName = {
            suppliers: {
                fullname: "Nhà cung cấp",
                code: "Mã nhà cung cấp",
                date_of_birth: "Ngày sinh",
                account_number: "Số tài khoản",
                account_name: "Chủ tài khoản",
                apartment_number: "Số nhà",
                nation_id: "Quốc gia",
                province_id: "Tỉnh/Thành phố",
                district_id: "Quận/Huyện/Thị xã",
                ward_id: "Phường/Xã/Thị trấn",
                hamlet_id: "Thôn/Xóm/Tổ",
                mobile: "Số điện thoại",
                email: "Email",
                identity_card_number: "Chứng minh thư",
                website: "Website",
                bank_name: "Ngân hàng",
                bank_province_id: "Tỉnh/Thành phố ngân hàng",
                bank_branch: "Chi nhánh ngân hàng",
                groups: "Nhóm",
                type: "Đối tượng",
                tax_code: "Mã số thuế",
                deputy_name: "Người đại diện",
                deputy_role: "Chức vụ",
                invoice_export_address: "Địa chỉ xuất hóa đơn",
                note: 'Ghi chú',
                short_name: 'Tên viết tắt'
            },
            supplier_contacts: {
                supplier_contacts: "Người liên hệ"
            },
            supplier_deputies: {
                supplier_deputies: "Người đại diện"
            },
            supplier_banks: {
                supplier_banks: "Ngân hàng"
            },
            supplier_banks_middle: {
                supplier_banks_middle: "Ngân hàng trung gian"
            },
        }
    })
</script>
@endsection
