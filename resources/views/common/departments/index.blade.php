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
Quản lý phòng ban
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('departments') }}
@endsection
@section('content')
<div class="row" ng-controller="Departments" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createDepartment" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                    <a href="{{ route('departments.exportCSV') }}" class="btn btn-primary export-csv-button"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('departments.exportExcel') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i>Xuất Excel</a>
                    <a href="{{ route('departments.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="department_list">

                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editDepartmentForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa phòng ban</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mã phòng ban</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text" name="code" ng-model="editingDepartment.code" ng-class="{'is-invalid': errors && errors.code}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong>
                                            <% errors.code[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tên phòng ban</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help">VD: "Phòng kế toán"</span>
                                    <input class="form-control" type="text" name="name" ng-model="editingDepartment.name" ng-class="{'is-invalid': errors && errors.name}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong>
                                            <% errors.name[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Group mail</label>
                                    <input class="form-control" type="text" name="email" ng-model="editingDepartment.email" ng-class="{'is-invalid': errors && errors.email}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.email">
                                        <strong>
                                            <% errors.email[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control" type="text" name="telephone" ng-model="editingDepartment.telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                        <strong>
                                            <% errors.telephone[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <input class="form-control" type="text" name="description" ng-model="editingDepartment.description">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tp duyệt xuất hàng vượt hạn mức công nợ khách hàng (%)  <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="number" name="over_limit_approval" ng-model="editingDepartment.over_limit_approval" ng-class="{'is-invalid': errors && errors.over_limit_approval}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.over_limit_approval">
                                        <strong>
                                            <% errors.over_limit_approval[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tp duyệt xuất hàng vượt hạn mức công nợ nhân viên (%) <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="number" name="over_limit_approval_employee" ng-model="editingDepartment.over_limit_approval_employee" ng-class="{'is-invalid': errors && errors.over_limit_approval_employee}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.over_limit_approval_employee">
                                        <strong>
                                            <% errors.over_limit_approval_employee[0] %>
                                        </strong>
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Trưởng phòng</label>
                                    <select class="form-control select2-in-modal" name="department_lead_id" ng-model="editingDepartment.department_lead_id" ng-class="{'is-invalid': errors && errors.department_lead_id}">
                                        <option value="">Chọn trưởng phòng</option>
                                        <option ng-repeat="t in employees track by $index" ng-value="t.id" ng-selected="t.id === editingDepartment.department_lead_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="department_lead_approve_principle_order" name="department_lead_approve_principle_order"
                                                   ng-model="editingDepartment.department_lead_approve_principle_order" ng-checked="editingDepartment.department_lead_approve_principle_order == 1">
                                            <label class="border-checkbox-label m-0" for="department_lead_approve_principle_order">Trưởng phòng duyệt ĐH nguyên tắc </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="allow_create_project_quotation" name="allow_create_project_quotation"
                                                   ng-model="editingDepartment.allow_create_project_quotation"
                                                   ng-checked="editingDepartment.allow_create_project_quotation == 1">
                                            <label class="border-checkbox-label m-0" for="allow_create_project_quotation">Lập báo giá dự án</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="department_lead_disapprove_contract" name="department_lead_disapprove_contract"
                                                   ng-model="editingDepartment.department_lead_disapprove_contract"
                                                   ng-checked="editingDepartment.department_lead_disapprove_contract == 1">
                                            <label class="border-checkbox-label m-0" for="department_lead_disapprove_contract">Trưởng phòng không được duyệt hợp đồng</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quỹ rủi ro (%)</label>
                                    <input class="form-control" type="number" step=".01" name="risk_fund" ng-model="editingDepartment.risk_fund" ng-class="{'is-invalid': errors && errors.risk_fund}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.risk_fund">
                                        <strong>
                                            <% errors.risk_fund[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Thưởng năng suất (%)</label>
                                    <input class="form-control" type="number" step=".01" name="commission_get_percent" ng-model="editingDepartment.commission_get_percent" ng-class="{'is-invalid': errors && errors.commission_get_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_get_percent">
                                        <strong>
                                            <% errors.commission_get_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phân chia hoa hồng phòng (%)</label>
                                    <input class="form-control" type="number" step=".01" name="project_department_percent" ng-model="editingDepartment.project_department_percent" ng-class="{'is-invalid': errors && errors.project_department_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.project_department_percent">
                                        <strong>
                                            <% errors.project_department_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Chênh lệch trưởng phòng (%)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="number" step=".01" name="diff_department_lead_percent" ng-model="editingDepartment.diff_department_lead_percent" ng-class="{'is-invalid': errors && errors.diff_department_lead_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.diff_department_lead_percent">
                                        <strong>
                                            <% errors.diff_department_lead_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hoa hồng trưởng phòng (%)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="number" step=".01" name="commission_department_lead_percent" ng-model="editingDepartment.commission_department_lead_percent" ng-class="{'is-invalid': errors && errors.commission_department_lead_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_department_lead_percent">
                                        <strong>
                                            <% errors.commission_department_lead_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Duyệt vượt định mức (%)</label>
                                    <input class="form-control" type="number" step=".01" name="exceed_quota_percent" ng-model="editingDepartment.exceed_quota_percent" ng-class="{'is-invalid': errors && errors.exceed_quota_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.exceed_quota_percent">
                                        <strong>
                                            <% errors.exceed_quota_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hệ số khoán hiệu quả (%)</label>
                                    <input class="form-control" type="number" step=".01" name="coefficient_effective_percent" ng-model="editingDepartment.coefficient_effective_percent" ng-class="{'is-invalid': errors && errors.coefficient_effective_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.coefficient_effective_percent">
                                        <strong>
                                            <% errors.coefficient_effective_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Định mức điều chỉnh giá (%)</label>
                                    <input class="form-control" type="number" step=".01"
                                           name="max_extra_price_percent" ng-model="editingDepartment.max_extra_price_percent"
                                           ng-class="{'is-invalid': errors && errors.max_extra_price_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.max_extra_price_percent">
                                        <strong>
                                            <% errors.max_extra_price_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Thực hiện tính hạch toán hoa hồng theo</label>
                                    <select class="form-control" name="method_calculate_accounting_commission" ng-model="editingDepartment.method_calculate_accounting_commission" ng-class="{'is-invalid': errors && errors.method_calculate_accounting_commission}">
                                        <option value="1">Giá trị xuất hàng</option>
                                        <option value="2">Giá trị thực thu tiền</option>
                                    </select>
                                </div>


                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
    </div>

    <div class="modal fade" id="createDepartment" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createDepartmentForm">
            @csrf
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới phòng ban</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mã phòng ban</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text" name="code" ng-class="{'is-invalid': errors && errors.code}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                                        <strong>
                                            <% errors.code[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tên phòng ban</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help">VD: "Phòng kế toán"</span>
                                    <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                        <strong>
                                            <% errors.name[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Group mail</label>
                                    <input class="form-control" type="text" name="email" ng-class="{'is-invalid': errors && errors.email}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.email">
                                        <strong>
                                            <% errors.email[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control" type="text" name="telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                        <strong>
                                            <% errors.telephone[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <input class="form-control" type="text" name="description">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tp duyệt xuất hàng vượt hạn mức công nợ khách hàng (%) <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="number"  name="over_limit_approval" ng-class="{'is-invalid': errors && errors.over_limit_approval}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.over_limit_approval">
                                        <strong>
                                            <% errors.over_limit_approval[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Tp duyệt xuất hàng vượt hạn mức công nợ nhân viên (%)  <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="number"  name="over_limit_approval_employee" ng-class="{'is-invalid': errors && errors.over_limit_approval_employee}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.over_limit_approval_employee">
                                        <strong>
                                            <% errors.over_limit_approval_employee[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Trưởng phòng</label>
                                    <select class="form-control select2-in-modal" name="department_lead_id" ng-model="editingDepartment.department_lead_id" ng-class="{'is-invalid': errors && errors.department_lead_id}">
                                        <option value="">Chọn trưởng phòng</option>
                                        <option ng-repeat="t in employees track by $index" ng-value="t.id" ng-selected="t.id === editingDepartment.department_lead_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="department_lead_approve_principle_order" name="department_lead_approve_principle_order"
                                                   ng-model="editingDepartment.department_lead_approve_principle_order">
                                            <label class="border-checkbox-label m-0" for="department_lead_approve_principle_order">Trưởng phòng duyệt ĐH nguyên tắc </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="allow_create_project_quotation" name="allow_create_project_quotation"
                                                   ng-model="editingDepartment.allow_create_project_quotation">
                                            <label class="border-checkbox-label m-0" for="allow_create_project_quotation">Lập báo giá dự án</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox"
                                                   id="department_lead_disapprove_contract" name="department_lead_disapprove_contract"
                                                   ng-model="editingDepartment.department_lead_disapprove_contract">
                                            <label class="border-checkbox-label m-0" for="department_lead_disapprove_contract">Trưởng phòng không được duyệt hợp đồng</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quỹ rủi ro (%)</label>
                                    <input class="form-control" type="number" step=".01" name="risk_fund" ng-class="{'is-invalid': errors && errors.risk_fund}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.risk_fund">
                                        <strong>
                                            <% errors.risk_fund[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Thưởng năng suất (%)</label>
                                    <input class="form-control" type="number" step=".01" name="commission_get_percent" ng-class="{'is-invalid': errors && errors.commission_get_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_get_percent">
                                        <strong>
                                            <% errors.commission_get_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phân chia hoa hồng phòng (%)</label>
                                    <input class="form-control" type="number" step=".01" name="project_department_percent" ng-class="{'is-invalid': errors && errors.project_department_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.project_department_percent">
                                        <strong>
                                            <% errors.project_department_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Chênh lệch trưởng phòng (%)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="number" step=".01" name="diff_department_lead_percent" ng-class="{'is-invalid': errors && errors.diff_department_lead_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.diff_department_lead_percent">
                                        <strong>
                                            <% errors.diff_department_lead_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hoa hồng trưởng phòng (%)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="number" step=".01" name="commission_department_lead_percent" ng-class="{'is-invalid': errors && errors.commission_department_lead_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_department_lead_percent">
                                        <strong>
                                            <% errors.commission_department_lead_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Duyệt vượt định mức (%)</label>
                                    <input class="form-control" type="number" step=".01" name="exceed_quota_percent" ng-class="{'is-invalid': errors && errors.exceed_quota_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.exceed_quota_percent">
                                        <strong>
                                            <% errors.exceed_quota_percent[0] %>
                                        </strong>
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Hệ số khoán hiệu quả (%)</label>
                                    <input class="form-control" type="number" step=".01" name="coefficient_effective_percent" ng-model="editingDepartment.coefficient_effective_percent" ng-class="{'is-invalid': errors && errors.coefficient_effective_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.coefficient_effective_percent">
                                        <strong>
                                            <% errors.coefficient_effective_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Định mức điều chỉnh giá (%)</label>
                                    <input class="form-control" type="number" step=".01"
                                           name="max_extra_price_percent" ng-model="editingDepartment.max_extra_price_percent"
                                           ng-class="{'is-invalid': errors && errors.max_extra_price_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.max_extra_price_percent">
                                        <strong>
                                            <% errors.max_extra_price_percent[0] %>
                                        </strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Thực hiện tính hạch toán hoa hồng theo</label>
                                    <select class="form-control" name="method_calculate_accounting_commission" ng-class="{'is-invalid': errors && errors.method_calculate_accounting_commission}">
                                        <option value="1">Giá trị xuất hàng</option>
                                        <option value="2">Giá trị thực thu tiền</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="modalExport" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xuất excel</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Chọn công ty</label>
                        <select ng-model="company_id" class="form-control" id="select2-company-1">
                            <option value="">Chọn công ty</option>
                            <option value="all">Tất cả</option>
                            @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Chọn mục xuất</label>
                        <div class="checkbox" id="checkboxes">
                            <div ng-repeat="c in columnOptions">
                                <input type="checkbox" name="column-export" id="c.column"
                                       ng-click="chooseColumnExport($event)"
                                       data-url="" value="<%c.column%>"/>
                                <label for="name"><%c.name%></label>
                            </div>
                        </div>

                    </div>

                    <div class="form-group" >
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                            <i class="fa fa-print"></i> Xuất
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="modalExportCSV" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xuất CSV</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Chọn công ty</label>
                        <select ng-model="company_id" class="form-control" id="select2-company-2">
                            <option value="">Chọn công ty</option>
                            <option value="all">Tất cả</option>
                            @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Chọn mục xuất</label>
                        <div class="checkbox">
                            <div ng-repeat="c in columnOptions">
                                <input type="checkbox" name="column-export" id="c.column"
                                       ng-click="chooseColumnExport($event)"
                                       data-url="" value="<%c.column%>"/>
                                <label for="name"><%c.name%></label>
                            </div>
                        </div>

                    </div>

                    <div class="form-group" >
                        <button type="button" class="btn btn-success btn-cons" ng-click="handleExportCSV()">
                            <i class="fa fa-print"></i> Xuất
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    const url = '{{ route('departmentRegulations', 'departmentId') }}';

    let table = new DATATABLE('department_list', {
        ajax: {
            url: '{!! route('departments.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT'},
            @if($is_big_boss)
            {
                data: 'company',
                title: 'Công ty',
                render: function(data) {
                    return data ? data.name : '';
                }
            },
            @endif
            {data: 'code', title: 'Mã phòng ban'},
            {data: 'name', title: 'Tên phòng ban'},
            {data: 'telephone', title: 'Số điện thoại'},
            {data: 'email', title: 'Group email'},
            {data: 'description', title: 'Ghi chú'},
            {
                data: 'regulations', orderable: false
            },
            {
                data: 'status',
                render: function (data) {
                    if(data == 0) {
                        return `<span class="bg-danger status-span">Khóa</span>`;
                    } else {
                        return `<span class="bg-success status-span">Hoạt động</span>`;
                    }
                }
            },
            {data: 'action', orderable: false, title: 'Hành động'}
        ],
        search_columns: [
            @if($is_big_boss)
            {
                data: 'company',
                search_type: "select",
                placeholder: "Công ty",
                column_data: @json(\App\Model\Common\Company::getForSelect())
            },
            @endif
            {data: 'name', search_type: "text", placeholder: "Tên phòng ban"},
            {data: 'telephone', search_type: "text", placeholder: "Số điện thoại"},
            {data: 'email', search_type: "text", placeholder: "Group email"},
            {
                data: 'status',
                search_type: "select",
                placeholder: "Trạng thái",
                column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]
            },
        ]
    }).datatable

    app.controller('Departments', function ($scope, $http) {
        $scope.editingDepartment = {};
        $scope.employees = EMPLOYEES;
        $('#department_list').on( 'click', '.edit', function () {
            $scope.editingDepartment = table.row( $(this).parents('tr') ).data();
            [
                'month_department_percent', 'month_department_lead_percent',
                'month_part_lead_percent', 'department_year_reward_percent',
                'part_year_reward_percent', 'exceed_quota_percent', 'risk_fund',
				'diff_department_lead_percent', 'commission_department_lead_percent',
				'project_department_percent', 'commission_get_percent', 'over_limit_approval', 'over_limit_approval_employee',
                'method_calculate_accounting_commission', 'department_lead_id', 'coefficient_effective_percent',
                'max_extra_price_percent', 'department_lead_approve_principle_order', 'allow_create_project_quotation', 'department_lead_disapprove_contract'
            ].forEach(key => {
                $scope.editingDepartment[key] = Number($scope.editingDepartment[key]);
            })
            $scope.editingDepartment.department_lead_approve_principle_order = !!$scope.editingDepartment.department_lead_approve_principle_order;
            $scope.editingDepartment.department_lead_disapprove_contract = !!$scope.editingDepartment.department_lead_disapprove_contract;
            $scope.editingDepartment.allow_create_project_quotation = !!$scope.editingDepartment.allow_create_project_quotation;
            $scope.errors = null;
            $scope.$apply();
            $('.select2-edit').trigger('change');
            $('#editDepartment').modal('show');
        } );

        $('#editDepartmentForm').submit(function(e) {
            e.preventDefault();
            var url = "/admin/departments/" + $scope.editingDepartment.id;
            var data = $('#editDepartmentForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#editDepartment').modal('hide');
                    document.getElementById("editDepartmentForm").reset();
                    table.ajax.reload();
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        })

        $('#createDepartmentForm').submit(function(e) {
            e.preventDefault();
            var url = "{!! route('departmentStore') !!}";
            var data = $('#createDepartmentForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#createDepartment').modal('hide');
                    document.getElementById("createDepartmentForm").reset();
                    table.ajax.reload();
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        })

        $('#editDepartment .select2-edit').select2({
            dropdownParent: $('#editDepartment .modal-content')
        });

        $('#createDepartment .select2-create').select2({
            dropdownParent: $('#createDepartment .modal-content')
        });


        $('#select2-company-1').select2({
            dropdownParent: $('#modalExport'),
        });

        $('#select2-company-2').select2({
            dropdownParent: $('#modalExportCSV')
        });

        $scope.column_exports = [];
        $scope.columnOptions = [
            {"name":"Tên phòng ban", "column":"name"},
            {"name":"Mã phòng ban", "column":"code"},
            {"name":"SĐT", "column":"telephone"},
            {"name":"Trạng thái", "column":"status"},
            {"name":"Group Email", "column":"email"},
        ];

        $(document).on('click', '.export-button', function (event) {
            event.preventDefault();
            $scope.$applyAsync();

            $("input[name='column-export']").prop('checked', false);
            $scope.column_exports = [];

            $('#modalExport').modal('show');
        });

        $(document).on('click', '.export-csv-button', function (event) {
            event.preventDefault();
            $scope.$applyAsync();

            $("input[name='column-export']").prop('checked', false);
            $scope.column_exports = [];

            $('#modalExportCSV').modal('show');
        });

        $scope.chooseColumnExport = function(e) {
            if (e.target.checked) $scope.column_exports.push(e.target.value)
            else $scope.column_exports = $scope.column_exports.filter(val => val != e.target.value);
        }

        $scope.handleExport = function () {
            if ($scope.company_id && $scope.column_exports.length > 0) {
                let url = "{{route('departments.exportExcel')}}";
                window.location.href = url + "?company_id="+$scope.company_id + "&columns=" + $scope.column_exports;
            }
        }

        $scope.handleExportCSV = function () {
            if ($scope.company_id && $scope.column_exports.length > 0) {
                let url = "{{route('departments.exportCSV')}}";
                window.location.href = url + "?company_id="+$scope.company_id + "&columns=" + $scope.column_exports;
            }
        }

    });
</script>
@include('partials.confirm')
@endsection
