<div class="modal fade" id="formRegulationModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold"><% modalTitle %></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h6>Điều kiện</h6>
                <div class="row pt-2">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Áp dụng cho</label>
                            <select class="form-control" ng-model="form.condition_type">
                                <option value="1">Hàng hóa</option>
                                <option value="2">Dịch vụ</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="col-md-6" ng-show="form.condition_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại hàng hóa</label>
                            <select class="form-control select2-in-modal" ng-model="form.product_types" multiple>
                                <option value="">Chọn loại hàng hóa</option>
                                <option ng-repeat="type in product_types" ng-value="type.value" ng-selected="form.product_types.includes(type.value)">
                                    <% type.name %>
                                </option>
                            </select>
                        </div>
                    </div> -->
                    <div class="col-md-6" ng-show="form.condition_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Bảng giá</label>
                            <select class="form-control select2-in-modal select2-condition-sale-type" ng-model="form.condition_sale_type">
                                <option ng-repeat="type in price_types" ng-value="type.id" ng-selected="type.id == form.condition_sale_type">
                                    <% type.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Bán</label>
                            <select class="form-control" ng-model="form.condition_compare_operator">
                                <option value="1">Lớn hơn</option>
                                <option value="2">Lớn hơn hoặc bằng</option>
                                <option value="3">Bằng</option>
                                <option value="4">Nhỏ hơn hoặc bằng</option>
                                <option value="5">Nhỏ hơn</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Theo</label>
                            <select class="form-control" ng-model="form.condition_compare_type">
                                <option value="net_price">Giá net</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Từ (%)</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.condition_compare_value_start">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.condition_compare_value_start">
                                        <strong><% errors['condition_compare_value_start'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label ml-5">đến (%)</label>
                            <div class="input-group mb-0">
                                <div class="btn-group" role="group" style="margin-top: 1px">
                                    <button id="btnGroupDrop1" type="button"
                                            class="btn btn-secondary dropdown-toggle" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                        <% form.condition_compare_value_end_operator == 1 ? '<=' : '<' %>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <a class="dropdown-item" href="#" ng-click="form.condition_compare_value_end_operator = 1"><=</a>
                                        <a class="dropdown-item" href="#" ng-click="form.condition_compare_value_end_operator = 2"><</a>
                                    </div>
                                </div>
                                <input class="form-control" only-number decimal-upto="2" ng-model="form.condition_compare_value_end">
                            </div>


                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.condition_compare_value_end">
                                        <strong><% errors['condition_compare_value_end'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="change_approver" ng-model="form.change_approver">
                                    <label class="border-checkbox-label m-0" for="change_approver">Chuyển duyệt Ban giám đốc</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h6>Thưởng năng suất tháng (%) </h6>
                <div class="row pt-2">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Giá trị được hưởng (%)</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.month_percent">
                        </div>
                    </div>
                    <div class="col-md-6">
                         <div class="form-group custom-group">
                            <label class="form-label required-label">Tính theo</label>
                            <select class="form-control" ng-model="form.month_type">
                                <option value="1">Theo doanh số xuất hàng đã đặt cọc</option>
                                <option value="2">Theo thực thu đủ tiền</option>
                            </select>
                        </div>
                    </div>
                </div>
                <h6>Thưởng năng suất quý (%)</h6>
                <div class="row pt-2">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Giá trị được hưởng (%)</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.after_commission_percent">
                        </div>
                    </div>
                </div>
                <h6>Điều kiện thưởng năng suất quý</h6>
                <div class="row pt-2" ng-repeat="condition in form.conditions_commissions track by $index">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thanh toán</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" style="border-top-right-radius: 0; border-bottom-right-radius: 0; border-right: 0">Từ</span>
                                <input type="text" class="form-control" ng-model="condition.from_day">
                                <span class="input-group-text" style="border: none; border-radius: unset">đến</span>
                                <input type="text" class="form-control" ng-model="condition.to_day">
                                <span class="input-group-text" style="border-top-left-radius: 0; border-bottom-left-radius: 0; border-left: 0">ngày</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Được hưởng (%)</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="condition.receive_percent">
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger" ng-click="removeConditionCommission($index)">
                            <i class="fa fa-trash-o"></i>
                        </button>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-primary" ng-click="addConditionCommission()">
                            <i class="fa fa-plus-circle"></i>
                        </button>
                    </div>
                </div>
{{--                <h6>Quỹ rủi ro (%)</h6>--}}
{{--                <div class="row pt-2">--}}
{{--                    <div class="col-md-6">--}}
{{--                        <div class="form-group custom-group">--}}
{{--                            <label class="form-label required-label">Giá trị quỹ rủi ro (%)</label>--}}
{{--                            <input class="form-control" only-number decimal-upto="2" ng-model="form.risk_fund_percent">--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <h6>Tỷ lệ phân chia thưởng thực hiện hợp đồng</h6>
                <div class="row pt-2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Trưởng phòng</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.department_bonus_contract_percent">
                        </div>

                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && (errors.employee_bonus_contract_percent || errors.part_bonus_contract_percent || errors.department_bonus_contract_percent)">
                                        <strong>Tổng phần trăm thực hiện hợp đồng phải bằng 100%</strong>
                                    </span>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Trưởng bộ phận</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.part_bonus_contract_percent">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhân viên</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.employee_bonus_contract_percent">
                        </div>
                    </div>
                </div>

                <h6>Tỷ lệ phân chia thưởng năng suất</h6>
                <div class="row pt-2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Trưởng phòng</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.department_percent">
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_percent">
                                        <strong><% errors['department_percent'][0] %></strong>
                                    </span>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Trưởng bộ phận</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.part_percent">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhân viên</label>
                            <input class="form-control" only-number decimal-upto="2" ng-model="form.employee_percent">
                        </div>
                    </div>
                </div>

                <div class="row pt-2">

                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success" ng-disabled="loading" ng-click="saveRegulation()"><i class="fa fa-save"></i> Lưu</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
            </div>
        </div>
    </div>
</div>
