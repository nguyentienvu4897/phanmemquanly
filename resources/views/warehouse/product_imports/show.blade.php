@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .basic-table {
        max-height: calc(100vh - 50px);
        width: 100%;
        overflow-x: scroll;
    }
    .basic-table .table {
        border-collapse: collapse;
        border-radius: 0.25em;
        margin-bottom: 0;
    }
    .basic-table th, .basic-table td {
        white-space: nowrap;
    }
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }
</style>
@endsection

@section('title')
Phiếu nhập hàng: {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4><% form.type_name %></h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#chung" role="tab" aria-expanded="true">
                                Thông tin chung
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.has_delivery">
                            <a class="nav-link" data-toggle="tab" href="#van_chuyen"brole="tab" aria-expanded="false">
                                Vận chuyển
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#boc_xep" role="tab" aria-expanded="false">
                                Bốc xếp
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                                Hạch toán
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="chung">
                            <div class="row">
                                <div class="col-md-3" ng-if="!form.is_import_direct">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu nhập kho</label>
                                        <div type="text" class="form-control">
                                            <a target="_blank" href="/admin/warehouse/warehouse_imports/<% form.warehouse_import.id %>/show"><% form.warehouse_import.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.is_import_direct && form.type != 8">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu yêu cầu nhập hàng</label>
                                        <div type="text" class="form-control">
                                            <a target="_blank" href="/admin/warehouse/product_import_requests/<% form.product_import_request.id %>/show"><% form.product_import_request.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.is_import_direct && form.type == 8">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu xuất hàng</label>
                                        <div type="text" class="form-control">
                                            <a target="_blank" href="/admin/warehouse/product_exports/<% form.product_export.id %>/show"><% form.join_export_request.product_export.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 10 || form.type == 8">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Ngày hạch toán</label>
                                        <input class="form-control date" ng-model="form.accounting_date" disabled />
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.accounting_date[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                            <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct" disabled>
                                            <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="!form.is_import_direct">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Kho nhập</label>
                                        <select class="form-control" ng-model="form.warehouse_id" disabled>
                                            <option value="">Chọn kho</option>
                                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                                <% w.full_name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="!form.is_import_direct">
                                    <div class="form-group custom-group">
                                        <label>Thủ kho</label>
                                        <input class="form-control" ng-value="form.warehouse_import.employee_create.info.fullname" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-if="(form.type == 4 || form.type == 9) && form.is_settlement">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Hợp đồng</label>
                                        <div class="input-group margin-bottom-10">
                                            <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_import_request.product_export_request.contract_code %>" disabled>
                                            <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.product_import_request.borrow_sell_request.contract_code %>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="(form.type == 4 || form.type == 9) && form.is_settlement">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ngày xuất</label>
                                        <div class="input-group margin-bottom-10">
                                            <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_import_request.product_export_request.date_accounting %>" disabled>
                                            <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.product_import_request.borrow_sell_request.date_accounting %>" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-if="form.product_transfer">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ứng với phiếu điều chuyển hàng</label>
                                        <div class="form-control">
                                            <a href="/admin/warehouse/product_transfers/<% form.product_transfer.id %>/show" target="_blank">
                                                <% form.product_transfer.code %>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.product_import_request.supplier && form.is_import_direct">
                                    <div class="form-group custom-group">
                                        <label>Nhà cung cấp</label>
                                        <input type="text" class="form-control" ng-model="form.product_import_request.supplier.fullname" disabled>
                                    </div>
                                </div>
								<div class="col-md-3" ng-if="form.product_import_request.customer && form.is_import_direct">
									<div class="form-group custom-group">
										<label>Khách hàng</label>
										<input type="text" class="form-control" value="<% form.product_import_request.customer.code %> - <% form.product_import_request.customer.fullname %>" disabled>
									</div>
								</div>
                                <div class="col-md-3" ng-if="form.warehouse_import.supplier">
                                    <div class="form-group custom-group">
                                        <label>Nhà cung cấp</label>
                                        <input type="text" class="form-control" ng-model="form.warehouse_import.supplier.fullname" disabled>
                                    </div>
                                </div>
								<div class="col-md-3" ng-if="form.warehouse_import.customer">
									<div class="form-group custom-group">
										<label>Khách hàng</label>
										<input type="text" class="form-control" value="<% form.warehouse_import.customer.code %> - <% form.warehouse_import.customer.fullname %>" disabled>
									</div>
								</div>
                                <div class="col-md-3" ng-if="form.warehouse_import.shipper">
                                    <div class="form-group custom-group">
                                        <label>Người giao hàng</label>
                                        <input type="text" class="form-control" ng-model="form.warehouse_import.shipper" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-if="form.type == 11">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/orders/buy_contract2/<% form.order_import_request.buy_contract2_id %>/show"><% form.order_import_request.buy_contract2_code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 15">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/orders/inland_buy_contract_new/<% form.inland_product_arrived_new.inland_buy_contract_new.id %>/show"><% form.inland_product_arrived_new.inland_buy_contract_new.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 11">
                                    <div class="form-group custom-group">
                                        <label>Tổng hợp chi phí nhập khẩu</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/orders/order_import_requests/<% form.order_import_request.id %>/show"><% form.order_import_request.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="form.type == 4 || form.type == 9">
                                    <div class="form-group custom-group">
                                        <label class="form-label"></label>
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" ng-checked="form.not_paying_bill == 1"
                                                       id="not_paying_bill" ng-model="form.not_paying_bill" disabled>
                                                <label class="border-checkbox-label m-0" for="not_paying_bill">Không trả hóa đơn</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 8 || form.type == 10">
                                    <div class="form-group custom-group">
                                        <label>Tài khoản có <span class="text-danger">(*)</span></label>
                                        <select class="select2 form-control"  ng-select2  ng-model="form.account_has" disabled>
                                            <option value="">Tài khoản có</option>
                                            <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_has"><% ac.name %></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 8 || form.type == 10">
                                    <div class="form-group custom-group">
                                        <label>Mã Vụ việc</label>
                                        <div class="input-group mb-0">
                                            <select class="select2 form-control" ng-select2 ng-model="form.work_id" disabled>
                                                <option value="">Chọn vụ việc</option>
                                                <option ng-repeat="w in works" value="<% w.id %>" ng-selected="w.id == form.work_id"><% w.code %> - <% w.name %></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group custom-group">
                                        <label>Ghi chú</label>
                                        <textarea rows="2" type="text" class="form-control" ng-model="form.note" disabled></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="van_chuyen">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Số Km dự kiến</label>
                                        <input type="text" class="form-control" ng-value="form.total_km_expected | number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Số Km chốt</label>
                                        <input type="text" class="form-control" ng-value="form.total_km_actual | number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Chi phí vận chuyển thực tế</label>
                                        <input type="text" class="form-control" ng-value="form.total_cost_transition | number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Thuế</label>
                                        <input type="text" class="form-control" ng-value="form.delivery_tax | number" disabled>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4" ng-if="form.delivery_cost">
                                    <div class="form-group">
                                        <label>Chi phí vận chuyển trên hợp đồng </label>
                                        <input type="text" class="form-control" ng-value="form.delivery_cost | number" disabled>
                                    </div>
                                </div> -->
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Nhân viên chịu phí </label>
                                        <input type="text" class="form-control" ng-value="form.payer_employee_amount | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Công ty chịu phí </label>
                                        <input type="text" class="form-control" ng-value="form.payer_company_amount | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <label><b>Chi tiết</b></label>
                            <div class="border mb-1 p-2" ng-repeat="t in form.trips">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group custom-group">
                                            <label>Chuyến xe </label>
                                            <div class="form-control">
                                                <a href="/admin/warehouse/delivery_trips/<% t.trip.id %>/show" target="_blank">
                                                    <% t.trip.name %>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group custom-group">
                                            <label>Nhân viên chịu phí </label>
                                            <input type="text" class="form-control" ng-value="t.payer_employee_amount | my_number" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group custom-group">
                                            <label>Công ty chịu phí </label>
                                            <input type="text" class="form-control" ng-value="t.payer_company_amount | my_number" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="boc_xep">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Loại hình thuê</label>
                                        <select class="select2 form-control" ng-model='form.arrange_delivery.rent_type' disabled>
                                            {{-- <option value="">Loại hình thuê</option> --}}
                                            <option value="1" ng-selected="form.arrange_delivery.rent_type == 1">Công ty</option>
                                            <option value="2" ng-selected="form.arrange_delivery.rent_type == 2">Thuê ngoài</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Nhà cung cấp</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.supplier_id" disabled>
                                            {{-- <option value="" >Nhà cung cấp</option> --}}
                                            <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.arrange_delivery.supplier_id">
                                                <% s.code +' '+ s.fullname %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Loại bốc xếp</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.arrange_type" disabled>
                                            {{-- <option value="">Loại bốc xếp</option> --}}
                                            <option ng-repeat="a in arrangeDeliveries" ng-value="a.id" ng-selected="a.id == form.arrange_delivery.arrange_type">
                                                <% a.type_name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Khối lượng hàng (Tấn)</label>
                                        <input type="text" only-number decimal-upto="2" class="form-control text-right" ng-model="form.arrange_delivery.weight" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Đơn giá bốc xếp</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.price" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Số tiền</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.total_money" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>VAT</label>
                                        <div class="input-group mb-0">
                                            <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="form.arrange_delivery.vat" disabled>
                                            <span class="input-group-addon">%</span>
                                            <input class="form-control text-right" type="text" value="<% form.arrange_delivery.vat_price %>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Số tiền sau VAT</label>
                                        <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.after_total_money" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tài khoản nợ </label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.account" disabled>
                                            {{-- <option value="">Tài khoản nợ</option> --}}
                                            <option ng-repeat="ac in accounts" ng-value="ac.identify_number" ng-selected="ac.identify_number = form.arrange_delivery.account"><% ac.identify_number +' - '+ ac.name %></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Mã phí</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.cost_debt" disabled>
                                            <option value="">Chọn mã phí</option>
                                            <option ng-repeat="c in cost_debts" ng-value="c.id" ng-selected="c.id == form.arrange_delivery.cost_debt"><% c.name %></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Vụ việc</label>
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.work" disabled>
                                            <option value="">Chọn vụ việc</option>
                                            <option ng-repeat="w in works" ng-value="w.id" ng-selected="w.id == form.arrange_delivery.work"><% w.name %></option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-header d-flex align-items-center">
                                <h4>Bảng chi tiết người nhận việc</h4>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-300">Nhân viên</th>
                                            <th class="space-normal">Số tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="item in form.executors">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <% item.employee_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <input type="text" class="form-control" ng-model="item.employee_price"/>
                                            </td>
                                        </tr>

                                        <tr ng-if="form.executors.length == 0">
                                            <td colspan="5">
                                                Không có dữ liệu
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="hach_toan">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th class="v-align-middle">Tên tài khoản</th>
                                    <th class="v-align-middle">Số tài khoản</th>
                                    <th class="v-align-middle">Nợ</th>
                                    <th class="v-align-middle">Có</th>
                                    <th class="v-align-middle">Mã đối tượng</th>
                                    <th class="v-align-middle">Tên đối tượng</th>
                                    <th class="v-align-middle">Mã vụ việc</th>
                                    <th class="v-align-middle">Tên vụ việc</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="a in form.accounting track by $index">
                                    <td class="text-left"><% a.account.name %></td>
                                    <td  class="text-left"><% a.account.identify_number %></td>
                                    <td class="text-right v-align-middle"><% a.type == 1 ? (a.money_value_exchange | number:0.0-0) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange | number:0.0-0) : '' %></td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                                        <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                        <span ng-if="a.product_id"><% a.product.code %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                                        <span ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                        <span ng-if="a.product_id"><% a.product.name %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                        <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                    </td>

                                    <td class="text-left v-align-middle" >
                                        <span ng-if="a.work_id"><% a.work.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.work_id"><% a.work.name %></span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3" title="Xem chi tiết" ng-if="form.type == 11 || form.type == 15 || form.type == 2">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                                role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>

                        <li class="nav-item" ng-if="form.type == 15 || form.type == 2 || form.type == 11 || form.type == 16">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_HD"
                                role="tab" aria-expanded="false">
                                Chi phí HĐ
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te_co_tinh_thue"
                                role="tab" aria-expanded="false">
                                Chi phí quốc tế có tính thuế nhập khẩu
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te_khong_tinh_thue"
                                role="tab" aria-expanded="false">
                                Chi phí quốc tế không tính thuế nhập khẩu
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.has_inland_cost">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_noi_dia"
                            role="tab" aria-expanded="false">
                            Chi phí nội địa
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_boc_ha_hang_tai_kho"
                                role="tab" aria-expanded="false" >
                                </i> Chi phí bốc hạ hàng tại kho
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#phan_bo"
                                role="tab" aria-expanded="false">
                                Tính giá thành nhập kho
                            </a>
                        </li>
                        <li class="nav-item" ng-if="!form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#phan_bo_chi_phi" role="tab" aria-expanded="false">
                                Phân bổ chi phí
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#phan_bo_hang_giu" ng-if="form.type == 11 || form.type == 12 || form.type == 13 || form.type == 15 || form.type == 2"
                                role="tab" aria-expanded="false">
                                Phân bổ hàng giữ
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#giao_hang_nhanh"
                                role="tab" aria-expanded="false">
                                Phân bổ chi phí vận chuyển nhanh
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Đơn vị tính</th>
                                    <th>Số lượng</th>
                                    <th>Giá NCC (<% form.currency %>)</th>
                                    <th>Thành tiền giá NCC (<% form.currency %>)</th>
                                    <th ng-if="form.showListedPrice">Giá niêm yết</th>
                                    <th ng-if="form.showListedPrice">Giá bán</th>
                                    <th ng-if="form.showListedPrice">Thành tiền giá bán</th>
                                    <th ng-if="form.has_rebate_price">Chiết khấu</th>
                                    <th ng-if="form.showListedPrice">Giảm giá</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua duyệt</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua duyệt</th>
                                    <th ng-if="form.type == 2 || form.type == 16">% VAT</th>
                                    <th ng-if="form.type == 2 || form.type == 16">Số tiền VAT</th>
                                    <th>Kho kế toán</th>
                                    <th>Số lượng</th>
                                    <th ng-if="form.type == 8 || form.type == 10">Tài khoản nợ</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowSpan %>"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.product_name %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.model_name %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.code %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.brand_name %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.unit_name %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-center"><% product.qty %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right"><% product.supplier_price %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right"><% product.amount | number:0 %></td>

                                        <td rowspan="<% product.rowSpan %>" ng-if="form.showListedPrice" class="text-right"><% product.price | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.showListedPrice" class="text-right"><% product.price_after_extra | number:0  %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.showListedPrice" class="text-right"><% product.total_amount_after_extra | number:0  %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.has_rebate_price" class="text-right"><% (product.rebate_price) | number:0  %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.showListedPrice" class="text-right"><% (product.discount_price) | number:0  %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.is_settlement" class="text-right"><% product.price_buy | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.is_settlement" class="text-right"><% product.amount_price_buy | number:0  %></td>

                                        <td rowspan="<% product.rowSpan %>" ng-if="form.type == 2 || form.type == 16" class="text-right"><% product.vat_percent %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="form.type == 2 || form.type == 16" class="text-right"><% product.vat_cost | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="warehouse in product.acc_warehouses">
                                        <td class="td-width-150">
                                            <div class="d-flex">
                                                <select class="form-control" ng-model="warehouse.accounting_warehouse_id" disabled>
                                                    <option value="">Chọn kho kế toán</option>
                                                    <option ng-repeat="w in accounting_warehouses" value="<% w.id %>" ng-selected="w.id == warehouse.accounting_warehouse_id">
                                                        <% w.code %>
                                                    </option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="warehouse.qty" disabled/>
                                        </td>
                                        <td ng-if="form.type == 8 || form.type == 10">
                                            <select class="select2 form-control"  ng-select2  ng-model="warehouse.account_debt" disabled>
                                                <option value="">Tài khoản nợ</option>
                                                <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == warehouse.account_debt"><% ac.name %></option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.products.length && form.vat_percent > 0 && form.showListedPrice">
                                        <td colspan="6" class="text-center"><b>Thành tiền</b></td>
                                        <td class="text-center"><b><% form.sum_qty %></b></td>
                                        <td></td>
                                        <td class="text-right"><b><% form.sum_price | number:0 %></b></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.showListedPrice"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                        <td ng-if="form.product_import_request.product_export_request.type == 17"></td>
                                        <td ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.is_settlement"></td>
                                        <td class="text-right" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy | my_number %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length && form.vat_percent > 0 && form.showListedPrice">
                                        <td colspan="6" class="text-center"><b>VAT (<% form.vat_percent %>%)</b></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.showListedPrice"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                        <td ng-if="form.product_import_request.product_export_request.type == 17"></td>
                                        <td ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.is_settlement"></td>
                                        <td class="text-right" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_vat | my_number %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length">
                                        <td colspan="6" class="text-center"><b>Tổng</b></td>
                                        <td class="text-center"><b><% form.sum_qty %></b></td>
                                        <td></td>
                                        <td class="text-right"><b><% form.sum_price_after_vat | number:0 %></b></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.showListedPrice"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                        <td ng-if="form.product_import_request.product_export_request.type == 17"></td>
                                        <td ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.is_settlement"></td>
                                        <td class="text-right" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_after_vat | my_number %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice_percent && form.showListedPrice && !form.has_rebate_price">
                                        <td colspan="6" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                        <td class="text-center"></td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right" ng-if="form.showListedPrice"><b><% (form.sum_amount_after_extra * form.sale_invoice_percent / 100) | number:0 %></b></td>
                                        <td ng-if="form.product_import_request.product_export_request.type == 17"></td>
                                        <td ng-if="form.showListedPrice"></td>
                                    </tr>
                                    <tr ng-if="form.has_rebate_price && form.rebate_price > 0">
                                        <td colspan="6" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-center"></td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.has_rebate_price && form.sale_invoice > 0">
                                        <td colspan="6" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-center"></td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td colspan="2" ng-if="form.showListedPrice"></td>
                                        <td class="text-right"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Đơn vị tính</th>
                                    <th>Số lượng</th>
                                    <th>Giá NCC (<% form.currency %>)</th>
                                    <th>Thành tiền giá NCC (<% form.currency %>)</th>
                                    <th ng-if="form.showListedPrice">Giá niêm yết</th>
                                    <th ng-if="form.showListedPrice">Giảm giá</th>
                                    <th ng-if="form.showListedPrice">Giá bán</th>
                                    <th ng-if="form.showListedPrice">Thành tiền giá bán</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua duyệt</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua duyệt</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.brand_name %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                    <td class="text-center"><% product.qty %></td>
                                    <td class="text-right"><% product.contract_product.supplier_price %></td>
                                    <td class="text-right"><% product.contract_product.total_exchanged_price | number:0 %></td>

                                    <td ng-if="form.showListedPrice" class="text-right"><% product.contract_product.price | number:0 %></td>
                                    <td ng-if="form.showListedPrice" class="text-right"><% (product.discount_price) | number:0  %></td>
                                    <td ng-if="form.showListedPrice" class="text-right"><% product.price_after_extra | number:0  %></td>
                                    <td ng-if="form.showListedPrice" class="text-right"><% product.total_amount_after_extra | number:0  %></td>
                                    <td ng-if="form.is_settlement" class="text-right"><% product.contract_product.price_buy | number:0 %></td>
                                    <td ng-if="form.is_settlement" class="text-right"><% product.contract_product.amount_price_buy | number:0  %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_HD" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên chi phí</th>
                                        <th>Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.order_import_request.invoice2.costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td>
                                            <% cost.value %>
                                            <div>Hợp đồng: <% cost.contract_value | number %></div>
                                            <div ng-repeat="p in cost.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.value | number %>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.order_import_request.invoice2.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane p-0" id="chi_phi_HD" ng-if="form.type == 15 || form.type == 2 || form.type == 16">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th class="td-width-300" rowspan="2">Chi phí</th>
                                        <th rowspan="2">Giá trị trước VAT (VNĐ) </th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2">Giá trị sau VAT (VNĐ)</th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.contract_costs">
                                        <td><% $index + 1 %></td>
                                        <td class="td-width-300">
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td><% cost.value_before_vat %></td>
                                        <td><% cost.vat_percent | number %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                    </tr>
                                    <tr ng-if="!form.contract_costs.length">
                                        <td colspan="8">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['inland_costs'][0] %></strong>
                            </span>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_quoc_te_co_tinh_thue" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-200">Tên chi phí </th>
                                    <th class="space-normal">Giá trị </th>
                                    <th class="td-width-150">Đơn vị tiền </th>
                                    <th class="space-normal">Tỉ giá </th>
                                    <th>Giá trị (VNĐ)</th>
                                    <th class="td-width-200">Nhà cung cấp </th>
                                    <th>File đính kèm </th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.foreign_costs">
                                        <td class="v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-right v-align-middle"><% cost.value %></td>
                                        <td class="text-center v-align-middle"><% cost.currency %></td>
                                        <td class="text-right v-align-middle"><% cost.exchange_rate %></td>
                                        <td class="text-right v-align-middle"><% cost.exchanged_value | number %></td>
                                        <td class="td-width-200 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.supplier_id" disabled>
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle" style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.foreign_costs.length">
                                        <td colspan="10">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_quoc_te_khong_tinh_thue" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-200">Tên chi phí </th>
                                    <th rowspan="2" class="space-normal">Giá trị </th>
                                    <th rowspan="2" class="td-width-150">Đơn vị tiền </th>
                                    <th rowspan="2" class="space-normal">Tỉ giá </th>
                                    <th rowspan="2">Giá trị (VNĐ)</th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2" class="td-width-200">Nhà cung cấp </th>
                                    <th rowspan="2">File đính kèm </th>
                                </tr>
                                <tr>
                                    <th class="td-width-75">%</th>
                                    <th>Số tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.foreign_costs_not_tax">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-200 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.cost_id']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.cost_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="cost.value_before_vat" disabled>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.value_before_vat']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.value_before_vat'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.currency_id" disabled>
                                                <option value="">Chọn đơn vị tiền</option>
                                                <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="cost.currency_id == c.id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.currency_id']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.currency_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="cost.exchange_rate" disabled>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.exchange_rate']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.exchange_rate'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% cost.exchanged_value | number %></td>
                                        <td class="text-right v-align-middle td-width-75">
                                            <input class="form-control text-right" ng-model="cost.vat_percent" disabled />
                                        </td>
                                        <td class="text-right v-align-middle"><% cost.vat_cost | number %></td>
                                        <td class="text-right v-align-middle"><% cost.value | number %></td>
                                        <td class="td-width-200 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.supplier_id" disabled >
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.supplier_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item m-0"
                                                    title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="foreign_not_tax_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                    <input ng-disabled="show" class="d-none foreign_not_tax_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="foreign_not_tax_document<% $index %>">
                                                </div>
                                                <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.attachment']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.attachment'][0] %></strong>
                                            </span>
                                        </td>

                                    </tr>
                                    <tr ng-if="!form.foreign_costs_not_tax.length">
                                        <td colspan="11">Không có chi phí</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0 basic-table" id="chi_phi_noi_dia" ng-if="form.has_inland_cost">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" style="min-width: 200px">Chi phí</th>
                                    <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị trước VAT (VNĐ)</th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" style="min-width: 100px" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2">Nhà cung cấp</th>
                                    <th rowspan="2" style="min-width: 200px">Ghi chú</th>
                                    <th rowspan="2" style="min-width: 150px">File đính kèm</th>
                                </tr>
                                <tr>
                                    <th style="min-width: 100px">%</th>
                                    <th style="min-width: 100px">Giá trị</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.inland_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td class="text-right"><% cost.value_before_vat %></td>
                                        <td class="text-center"><% cost.vat_percent %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                        <td><% cost.supplier.fullname %></td>
                                        <td><% cost.note %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.inland_costs.length">
                                        <td colspan="8">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_boc_ha_hang_tai_kho" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (VNĐ) </th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                        <th rowspan="2" class="td-width-350">Nhà cung cấp </th>
                                        <th rowspan="2">Ghi chú</th>
                                        <th rowspan="2">File đính kèm </th>
                                        <th rowspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th class="cost-cell">%</th>
                                        <th class="cost-cell">Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.pick_up_costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td><% cost.value_before_vat | number %></td>
                                        <td><% cost.vat_percent %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                        <td><% cost.supplier.fullname %></td>
                                        <td><% cost.note %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.pick_up_costs.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['pick_up_costs'][0] %></strong>
                            </span>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo" ng-if="form.is_foreign">
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Tỉ giá tính thuế</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request._exchange_rate | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Chi phí NCC (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_supplier_cost | my_number" disabled>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Chi phí quốc tế tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_foreign_cost_with_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Chi phí quốc tế không tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_foreign_cost_not_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Chi phí giao nhận hàng nội địa</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_inland_cost | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group custom-group">
                                        <label>Chi phí bốc hạ hàng tại kho</label>
                                        <input class="form-control" type="text" ng-value="form.sum_pick_up_cost | my_number" disabled>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4 mb-2">
                                    <button type="button" class="btn btn-primary btn-sm btn-small"
                                        ng-click="form.calculatePickUpCost()">
                                        <i class="fa fa-list"></i> Phân bổ chi phí bốc hàng
                                    </button>
                                </div> --}}
                            </div>
                            <div class="table-responsive basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="space-normal">Model</th>
                                            <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                            <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                            <th rowspan="2" class="space-normal">ĐVT</th>
                                            <th rowspan="2" class="space-normal">SL</th>
                                            <th rowspan="2" class="space-normal">Đơn giá</th>
                                            <th rowspan="2" class="space-normal">Thành tiền</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau thuế NK</th>
                                            <th colspan="2" class="space-normal">VAT hàng NK</th>
                                            <th rowspan="2" class="space-normal">CP quốc tế không tính thuế NK</th>
                                            <th rowspan="2" class="space-normal">CP giao nhận hàng nội địa</th>
                                            <th rowspan="2" class="space-normal">CP giao nhận hàng tại kho</th>
                                            <th rowspan="2" class="space-normal">Giá trị nhập kho</th>
                                            <th rowspan="2" class="space-normal">Đơn giá nhập kho</th>
                                        </tr>
                                        <tr>
                                            <th class="space-normal">%</th>
                                            <th class="td-width-125">Giá trị</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>

                                            <td class="v-align-middle">
                                                <% product.model_name %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.all_barcodes %>
                                            </td>
                                            <td class="td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | my_number %></td>
                                            <td class="text-right"><% product.exchanged_price | number:0 %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number:0 %></td>
                                            <td class="text-right"><% product.amount_after_vat | numberDecimal4 %></td>
                                            <td class="text-right"><% product.vat_percent | my_number %></td>
                                            <td class="text-right"><% product.vat_cost | my_number %></td>
                                            <td class="text-right"><% product.foreign_cost_not_tax | my_number %></td>
                                            <td class="text-right"><% product.inland_allocation | my_number %></td>
                                            <td class="text-right"><% product.pick_up_cost | my_number %></td>
                                            <td class="text-right"><% product.total | my_number %></td>
                                            <td class="text-right"><% product.import_price | my_number %></td>

                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.qty | my_number %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.order_import_request.total.amount_after_vat | my_number %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.order_import_request.total.vat_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.foreign_cost_not_tax | my_number %></b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.inland_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.sum_pick_up_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.sum_total | my_number %></b></td>
                                            <td class="text-right"><b><% form.sum_import_price | my_number %></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo_chi_phi" ng-if="!form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Hàng hóa</th>
                                    <th>ĐVT</th>
                                    <th>SL</th>
                                    <th>Đơn giá (VNĐ)</th>
                                    <th>Thành tiền (VNĐ)</th>
                                    <th ng-if="form.is_foreign">Chi phí NCC (VNĐ)</th>
                                    <th ng-if="form.is_foreign">Chi phí quốc tế tính thuế (VNĐ)</th>
                                    <th ng-if="form.is_foreign">Thuế NK (VNĐ)</th>
                                    <th ng-if="form.type == 11">Chi phí quốc tế không tính thuế(VNĐ)</th>
                                    <th ng-if="form.type == 15 || form.type == 2 || form.type == 16">Chi phí NCC</th>
                                    <th>Chi phí nội địa (VNĐ)</th>
                                    <th ng-if="form.type == 11">Thuế BVMT (VNĐ)</th>
                                    <th>Giá trị nhập kho (VNĐ)</th>
                                    <th>Đơn giá nhập kho (VNĐ)</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center"><% product.qty | number %></td>
                                        <td class="text-right"><% product.exchanged_price | number:0 %></td>
                                        <td class="text-right"><% product.total_exchanged_price | number:0 %></td>
                                        <td class="text-right" ng-if="form.is_foreign">
                                            <% product.supplier_allocation | number:0 %>
                                        </td>
                                        <td class="text-right" ng-if="form.is_foreign">
                                            <% product.foreign_allocation_with_tax | number:0 %>
                                        </td>
                                        <td class="text-right" ng-if="form.is_foreign">
                                            <% product.import_tax | number:0 %>
                                        </td>
                                        <td class="text-right" ng-if="form.type == 11">
                                            <% product.foreign_allocation_without_tax | number:0 %>
                                        </td>
                                        <td class="text-right" ng-if="form.type == 15 || form.type == 2 || form.type == 16">
                                            <% product.contract_cost_allocation | number:0 %>
                                        </td>
                                        <td class="text-right" ng-if="form.has_inland_cost"><% product.inland_allocation %></td>
                                        <td class="text-right" ng-if="form.type == 11"><% product.environment_tax | number:0 %></td>
                                        <td class="text-right"><% product.total | number:0 %></td>
                                        <td class="text-right"><% product.import_price | number:0 %></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo_hang_giu" ng-if="form.is_foreign">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-250">Tên hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>SL</th>
                                            <th class="td-width-450">Kinh doanh</th>
                                            <th>SL yêu cầu</th>
                                            <th>SL giữ</th>
                                            <th ng-if="!form.is_import_direct">Hạn giữ </th>
                                            <th ng-if="!form.is_import_direct">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.allocation_all" disabled>
                                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.need_allocation_products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>"><div><% product.product_name %></div></td>
                                            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                        </tr>
                                        <tr ng-repeat="detail in product.customers" ng-class="{'disabled': !detail.allocation}">
                                            <td>
                                                <div ng-if="detail.type == 1 || detail.type == 3">
                                                    <% detail.customer.code %>
                                                    <div ng-if="detail.invoice_detail2_id"> <a target="_blank" href="/admin/orders/order_request2/<% detail.invoice_detail.order_request.id %>/show"> <% detail.invoice_detail.order_request.code  %> </a>
                                                        - <% detail.invoice_detail.order_request.employee_create.info.fullname %> - <% detail.invoice_detail.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div ng-if="detail.firm_warranty_request"> <a target="_blank" href="/admin/orders/firm_warranty_requests/<% detail.firm_warranty_request.id %>/show"> <% detail.firm_warranty_request.code %> </a>
                                                        - <% detail.firm_warranty_request.employee_create.info.fullname %> - <% detail.firm_warranty_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% detail.invoice_detail.customer_name || detail.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% detail.invoice_detail.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="detail.invoice_detail.request_note"><b>Ghi chú:</b> <% c.invoice_detail.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="detail.type == 2">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% detail.invoice_detail.order_request.id %>/show"> <% detail.invoice_detail.order_request.code  %> </a>
                                                        - <% detail.invoice_detail.order_request.employee_create.info.fullname %> - <% detail.invoice_detail.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div><b>Tồn kho</b></div>
                                                </div>
                                            </td>
                                            <td><% detail.order_qty | number %></td>
                                            <td>
                                                <input type="text" class="form-control" ng-model="detail.qty" disabled/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['lots.'+ $parent.$index + '.customers.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="cost-cell" ng-if="!form.is_import_direct">
                                                <input class="form-control date" ng-model="detail.expire_prepick_date" ng-disabled="!detail.allocation">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['lots.'+ $parent.$index + '.customers.' + $index + '.expire_prepick_date'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center" ng-if="!form.is_import_direct">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="allocation<% $parent.$index %><% $index %>" ng-model="detail.allocation" disabled>
                                                        <label class="border-checkbox-label m-0" for="allocation<% $parent.$index %><% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="form.need_allocation_products.length == 0">
                                            <td>Không có dữ liệu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="giao_hang_nhanh" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-150">Người chịu phí </th>
                                        <th class="td-width-350">Khách hàng </th>
                                        <th class="td-width-100">Chi phí theo khách hàng </th>
                                        <th>File đính kèm </th>
                                        <th class="td-width-350">Hàng hóa </th>
                                        <th class="td-width-200">Phương thức giao hàng </th>
                                        <th>Tổng chi phí (<% form.currency %>)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="f in form.fast_deliveries">
                                        <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                            <% f.employee_code %> - <% f.employee_name %>
                                        </td>
                                        <td colspan="5" class="p-0"></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                            <% f.amount | number:0 %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="c in f.customers">
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-300">
                                            <% c.customer_code %> - <% c.customer_name %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                            <% c.amount %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="d-flex flex-column align-items-center" ng-if="c.attachment">
                                                    <div class="document-item">
                                                        <a href="<% c.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                        <a href="<% c.attachment %>" target="_blank" class="mt-1">File</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="p in c.products">
                                        <td class="v-align-middle td-width-300">
                                            <% p.product_code %> - <% p.product_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="p.method" disabled>
                                                <option value="">Chọn phương thức</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>

                                    <tr ng-if="!form.fast_deliveries.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo_hang_giu" ng-if="form.type == 15">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-250">Tên hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>SL</th>
                                            <th class="td-width-450">Kinh doanh</th>
                                            <th>SL yêu cầu</th>
                                            <th>SL giữ</th>
                                            <th ng-if="!form.is_import_direct">Hạn giữ </th>
                                            <th ng-if="!form.is_import_direct">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.allocation_all" disabled>
                                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.need_allocation_products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>"><div><% product.product_name %></div></td>
                                            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty %></td>
                                        </tr>
                                        <tr ng-repeat="detail in product.customers" ng-class="{'disabled': !detail.allocation}">
                                            <td>
                                                <div ng-if="detail.type == 1">
                                                    <% detail.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% detail.inland_contract_detail_new.order_request.id %>/show"> <% detail.inland_contract_detail_new.order_request.code %> </a>
                                                        - <% detail.inland_contract_detail_new.order_request.employee_create.info.fullname %> - <% detail.inland_contract_detail_new.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% detail.inland_contract_detail_new.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% detail.inland_contract_detail_new.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="detail.contract_detail.request_note"><b>Ghi chú:</b> <% c.contract_detail.request_note %></div>
                                                    </div>
                                                </div>
                                                <div ng-if="detail.type == 2">
                                                    <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% detail.inland_contract_detail_new.order_request.id %>/show"> <% detail.inland_contract_detail_new.order_request.code %> </a>
                                                        - <% detail.inland_contract_detail_new.order_request.employee_create.info.fullname %> - <% detail.inland_contract_detail_new.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div><b>Tồn kho</b></div>
                                                </div>
                                            </td>
                                            <td><% detail.order_qty | number %></td>
                                            <td><% detail.qty | number %></td>
                                            <td ng-if="!form.is_import_direct" class="cost-cell">
                                                <span ng-if="detail.allocation"><% detail.expire_prepick_date %></span>
                                                <b ng-if="!detail.allocation" class="text-danger">Không giữ</b>
                                            </td>
                                            <td ng-if="!form.is_import_direct" class="text-center">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="allocation<% $parent.$index %><% $index %>" ng-model="detail.allocation" disabled>
                                                        <label class="border-checkbox-label m-0" for="allocation<% $parent.$index %><% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo_hang_giu" ng-if="form.type == 2">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-250">Tên hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>SL</th>
                                            <th class="td-width-450">Kinh doanh</th>
                                            <th>SL yêu cầu</th>
                                            <th>SL giữ</th>
                                            <th ng-if="!form.is_import_direct">Hạn giữ </th>
                                            <th ng-if="!form.is_import_direct">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.allocation_all">
                                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.need_allocation_products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>"><div><% product.product_name %></div></td>
                                            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty %></td>
                                        </tr>
                                        <tr ng-repeat="detail in product.customers" ng-class="{'disabled': !detail.allocation}">
                                            <td>
                                                <% detail.customer_code %>
                                                <div> <a target="_blank" href="/admin/orders/inland_order_requests/<% detail.inland_order_request_id %>/show"> <% detail.inland_order_request.code %> </a>
                                                    - <% detail.inland_order_request.employee_create.info.fullname %> - <% detail.inland_order_request.employee_create.info.department.code %>
                                                </div>
                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% detail.inland_contract_detail.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% detail.inland_contract_detail.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="detail.inland_contract_detail.request_note"><b>Ghi chú:</b> <% detail.inland_contract_detail.request_note %></div>
                                                </div>
                                            </td>
                                            <td><% detail.order_qty | number %></td>
                                            <td>
                                                <input type="text" class="form-control" ng-model="detail.qty" disabled/>
                                            </td>
                                            <td class="cost-cell" ng-if="!form.is_import_direct">
                                                <input class="form-control date" ng-model="detail.expire_prepick_date" disabled>

                                            </td>
                                            <td class="text-center" ng-if="!form.is_import_direct">
                                                <div class="border-checkbox-section" title="Cần giữ">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="allocation<% $parent.$index %><% $index %>" ng-model="detail.allocation">
                                                        <label class="border-checkbox-label m-0" for="allocation<% $parent.$index %><% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div ng-if="form.type == 2 || form.type == 16" class="mt-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        Tổng chi phí trước thuế
                                    </div>
                                    <div class="col-md-6 p-b-5">
                                        <input class="form-control text-right" value="<% form.sum_inland_cost_before_vat | number:0 %>"
                                               type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-6 p-b-5">
                                        <input class="form-control text-right" value="<% form.sum_vat_inland_cost | number:0 %>"
                                               type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        Tổng chi phí sau thuế
                                    </div>
                                    <div class="col-md-6 p-b-5">
                                        <input class="form-control text-right" value="<% form.sum_inland_cost_after_vat | number:0 %>"
                                               type="text" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class=" col-md-6 text-right">
                                        Tổng tiền hàng trước thuế
                                    </div>
                                    <div class="col-md-6 p-b-5">
                                        <input class="form-control text-right" value="<% form.sum_price | number:0 %>"
                                               type="text" disabled>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        VAT
                                    </div>
                                    <div class="col-md-6 p-b-5">
                                        {{-- <div class="input-group mb-0"> --}}
                                            {{-- <input class="form-control text-right" type="text" ng-value="form.vat_percent" disabled>
                                            <span class="input-group-addon">%</span> --}}
                                            <input class="form-control text-right" type="text" value="<% form.vat_cost | number:0 %>"
                                                   disabled><span class="help-block"></span>
                                        {{-- </div> --}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        Tổng tiền hàng sau thuế
                                    </div>
                                    <div class="col-md-6 p-b-10">
                                        <input class="form-control text-right" value="<% form.sum_price_after_vat | number:0 %>"
                                               type="text" disabled>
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
        @if ($object->canEdit())
        <a href="{{ route('productImport.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('productImport.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.OrderImportContractCost')
@include('partials.classes.warehouse.OrderImportContract')
@include('partials.classes.warehouse.SupplierImportCost')
@include('partials.classes.warehouse.PickUpCost')
@include('partials.classes.warehouse.InlandContractImportCost')
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.ProductImportLotAccounting')
@include('partials.classes.warehouse.ProductImportLotCustomer')
@include('partials.classes.warehouse.ProductImportLot')
@include('partials.classes.warehouse.ProductImportTabProduct')
@include('partials.classes.warehouse.ProductImportTab')
@include('partials.classes.warehouse.ProductImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductImport(@json($data), {mode: 'show'});
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);
    $scope.accounts = @json($accounts);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.accounts_s = @json($accounts_s);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    @include('warehouse.product_imports.formJs')
})
</script>
@endsection
