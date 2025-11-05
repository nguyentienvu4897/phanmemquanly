@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất hàng: {{ $object->code }}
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
                            <a class="nav-link active" data-toggle="tab" href="#chung"
                            role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('chung')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chung')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin chung <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.has_delivery">
                            <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('van_chuyen')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('van_chuyen')" title="Vui lòng kiểm tra lại mục này"></i> Vận chuyển <span class="text-danger">(*)</span>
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
                            <div class="col-md-3" ng-if="form.type == 18">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại xuất</label>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.type[0] %></strong>
                                </span>
                            </div>
                            </div>
                                <div class="col-md-3" ng-if="!form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu xuất kho</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/warehouse/warehouse_exports/<% form.warehouse_export.id %>/show"><% form.warehouse_export.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.is_export_direct && form.type != 9">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu yêu cầu xuất hàng</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/warehouse/product_export_requests/<% form.product_export_request.id %>/show"><% form.product_export_request.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.is_export_direct && form.type == 9">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Phiếu yêu cầu xuất ghép</label>
                                        <div class="form-control">
                                            <a target="_blank" href="/admin/warehouse/join_export_requests/<% form.join_export_request.id %>/show"><% form.join_export_request.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 9 || form.type == 10">
                                    <div class="form-group custom-group">
                                        <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
                                        <select class="select2 form-control" ng-select2 ng-model="form.account_debt" disabled>
                                            <option value="">Tài khoản nợ</option>
                                            <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_debt"><% ac.name %></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                            <input class="border-checkbox" type="checkbox" id="xuat_thang" ng-model="form.is_export_direct" disabled>
                                            <label class="border-checkbox-label" for="xuat_thang">Xuất thẳng</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 18 || form.type == 9 || form.type == 10">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Ngày hạch toán</label>
                                        <input class="form-control date" ng-model="form.accounting_date" disabled />
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.accounting_date[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 18">
                                    <div class="form-group custom-group">
                                        <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
                                        <select class="select2 form-control arrange-delivery-account" ng-model="form.account_debt" disabled>
                                            <option value="">Tài khoản nợ</option>
                                            <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_debt"><% ac.name %></option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['account_debt'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="!form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label>Kho</label>
                                        <input class="form-control" value="<% form.warehouse_export.warehouse.code %> - <% form.warehouse_export.warehouse.name %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="!form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label>Thủ kho</label>
                                        <input class="form-control" ng-value="form.warehouse_export.employee_create.info.fullname" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 4">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng mua</label>
                                        <div class="form-control">
                                            <a ng-if="form.contract_type == 'App\\Model\\Order\\InlandBuyContract'" target="_blank" href="/admin/orders/inland_buy_contracts/<% form.contract_id %>/show"><% form.contract_code %></a>
                                            <a ng-if="form.contract_type == 'App\\Model\\Order\\InlandBuyContract2'" target="_blank" href="/admin/orders/inland_buy_contract2/<% form.contract_id %>/show"><% form.contract_code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 4">
                                    <div class="form-group custom-group">
                                        <label>Nhà cung cấp</label>
                                        <input type="text" class="form-control" value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.has_contract">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng</label>
                                        <div class="form-control">
                                            <a ng-if="form.contract.type == 1" target="_blank" href="/admin/contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 2" target="_blank" href="/admin/sale/sale_orders/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 3" target="_blank" href="/admin/sale/rule_contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 4" target="_blank" href="/admin/sale/liquidation_contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 5" target="_blank" href="/admin/sale/liquidation_orders/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 6" target="_blank" href="/admin/sale/contract_addition_annexes/<% form.contract.id %>/show"><% form.contract.code %></a>
                                            <a ng-if="form.contract.type == 7" target="_blank" href="/admin/sale/rule_contract_annexes/<% form.contract.id %>/show"><% form.contract.code %></a>

                                            <a ng-if="form.service_contract_id" target="_blank" href="/admin/sale/service_contracts/<% form.service_contract_id %>/show"><% form.service_contract.code %></a>
                                            <a ng-if="form.project_contract_id" target="_blank" href="/admin/sale/project_contracts/<% form.project_contract_id %>/show"><% form.project_contract.code %></a>
                                            <a ng-if="form.firm_contract_id" target="_blank" href="/admin/sale/firm-contracts/<% form.firm_contract_id %>"><% form.firm_contract.code %></a>
                                            <a ng-if="form.wr_service_contract_id" target="_blank" href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract_id %>/show"><% form.wr_service_contract.code %></a>


                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.has_customer && !form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label>Khách hàng</label>
                                        <input type="text" class="form-control" value="<% form.warehouse_export.customer.code %> - <% form.warehouse_export.customer.fullname %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.has_customer && form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label>Khách hàng</label>
                                        <input type="text" class="form-control" value="<% form.product_export_request.customer.code %> - <% form.product_export_request.customer.fullname %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="!form.is_export_direct">
                                    <div class="form-group custom-group">
                                        <label>Người nhận hàng</label>
                                        <input type="text" class="form-control" ng-model="form.warehouse_export.receiver.info.fullname" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label>Tài khoản có <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control arrange-delivery-account" ng-model="form.account_has" disabled>
                                        <option value="">Tài khoản có</option>
                                        <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_has"><% ac.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['account_has'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Người yêu cầu</label>
                                        <input type="text" class="form-control" ng-model="form.export_requester" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Phòng ban</label>
                                        <input class="form-control" ng-value="form.export_request_department" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3"  ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label>Mã phí</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-model="form.cost_debt_id" disabled>
                                            <option value="">Chọn mã phí</option>
                                            <option ng-repeat="c in cost_debts" ng-value="c.id" ng-selected="c.id == form.cost_debt_id"><% c.name %></option>
                                        </select>
                                        <span class="input-group-addon" ng-click="addCostDebts()" title="Thêm nhanh"><i class="fa fa-plus" ></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['cost_debt_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 18 || form.type == 9 || form.type == 10">
                                <div class="form-group custom-group">
                                    <label>Mã Vụ việc</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-model="form.work" disabled>
                                            <option value="">Chọn vụ việc</option>
                                            <option ng-repeat="w in works" ng-value="w.id" ng-selected="w.id == form.work"><% w.code %> - <% w.name %></option>
                                        </select>
                                        <span ng-if="form.type == 18" class="input-group-addon" ng-click="addWorks()" title="Thêm nhanh"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['work'][0] %></strong>
                                    </span>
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

                                <div class="col-md-3" ng-if="form.type == 7">
                                    <div class="form-group custom-group">
                                        <label>Hệ số điều chuyển</label>
                                        <input type="number" class="form-control" ng-model="form.branch_transfer_coefficient" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label>Ghi chú</label>
                                        <input class="form-control" ng-model="form.note" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="form.type == 18">
                                    <div class="form-group custom-group">
                                        <label class="form-label">File đính kèm: </label>
                                        <div class="d-flex">
                                            <div class="document-item" ng-repeat="d in form.documents">
                                                <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                            </div>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                        <strong><% errors['attachments'][0] %></strong>
                                    </span>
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
                                <div class="col-md-4" ng-if="form.delivery_cost">
                                    <div class="form-group custom-group">
                                        <label>Chi phí vận chuyển trên hợp đồng </label>
                                        <input type="text" class="form-control" ng-value="form.delivery_cost | number" disabled>
                                    </div>
                                </div>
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
                                        <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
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
                                        <th class="v-align-middle">Mã phí</th>
                                        <th class="v-align-middle">Mã vụ việc</th>
                                        <th class="v-align-middle">Tên vụ việc</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="a in form.accounting track by $index">
                                        <td class="text-left"><% a.account.name %></td>
                                        <td class="text-left"><% a.account.identify_number %></td>
                                        <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
                                        <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>

                                        <td class="text-left v-align-middle">
                                            <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                                            <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                            <span ng-if="a.product_id"><% a.product.code %></span>
                                            <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                                            <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <span ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                                            <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                            <span ng-if="a.product_id"><% a.product.name %></span>
                                            <span ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                                            <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                            <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                        </td>
                                        <td class="text-left v-align-middle" >
                                            <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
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
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                               role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border table-hover">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2" style="min-width: 250px">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2" ng-if="form.is_sale">Giá niêm yết</th>
                                <th rowspan="2" ng-if="form.type == 17">Chiết khấu</th>
                                <th rowspan="2" ng-if="form.is_sale">Giảm giá bán</th>
                                <th rowspan="2" ng-if="form.is_sale || form.type == 4">Đơn giá bán</th>
                                <th rowspan="2" ng-if="form.is_sale || form.type == 4">Thành tiền bán</th>
                                <th rowspan="2" ng-if="form.type == 3">Giá niêm yết</th>
                                <th rowspan="2" ng-if="form.type == 3">Thành tiền</th>
                                <th rowspan="2" ng-if="form.status == 1">Đơn giá vốn</th>
                                <th rowspan="2" ng-if="form.status == 1">Thành tiền vốn</th>

                                <th colspan="2" ng-if="form.type == 4">Vat</th>
                                <th rowspan="2" >SL đề nghị</th>
                                <th rowspan="2" >SL thực xuất</th>

                                <th rowspan="2" ng-if="!form.is_export_base_unit">ĐV cơ bản</th>
                                <th rowspan="2" ng-if="!form.is_export_base_unit">SL theo ĐV cơ bản</th>
                                <th colspan="2" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Chi tiết xuất</th>
                                <th rowspan="2" ng-if="form.type == 4">Chi phí</th>
                                <th rowspan="2">Kho kế toán</th>
                                <th rowspan="2">Số lượng xuất</th>
                                <th ng-if="form.type == 9" rowspan="2">Tài khoản có</th>
                                <th colspan="2" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Chi tiết xuất</th>
                            </tr>
                            {{-- <tr ng-if="form.type == 4">
                                <th>%</th>
                                <th>Số tiền</th>
                            </tr>
                            <tr ng-if="!form.is_export_direct">
                                <th>Từ SL tồn kho</th>
                                <th><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                                <th>Từ SL tồn kho</th>
                                <th><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                            </tr> --}}
                            <tr>
                                <th ng-if="form.type == 4">%</th>
                                <th ng-if="form.type == 4">Số tiền</th>
                                <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Từ SL tồn kho</th>
                                <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                                <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Từ SL tồn kho</th>
                                <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products" ng-class="{'invalid': product.invalid}">
                                    <td rowspan="<% product.rowSpan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowSpan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale"><% product.price | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 17"><% (product.rebate_price) | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale"><% (product.discount_price) | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale || form.type == 4"><% product.price_after_extra | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale || form.type == 4"><% product.total_amount_after_extra | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 3"><% product.price | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 3"><% product.total_amount | number:0 %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.status == 1"><% (product.export_price * product.unit_coefficient) | number:0 %> / <% product.unit_name %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.status == 1"><% product.total_export_price | number:0 %></td>


                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 4"><% product.vat_percent | my_number %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 4"><% product.vat_cost | number %></td>


                                    <td rowspan="<% product.rowSpan %>" class="text-center"><% product.request_qty | number %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center"><% product.qty | number %></td>


                                    <td rowspan="<% product.rowSpan %>" ng-if="!form.is_export_base_unit"><% product.base_unit_name %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_base_unit"><% product.export_qty | number %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% product.export_from_stock | number %> <% product.base_unit_name %></td>
                                    <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">
                                        <span ng-if="form.type != 12">
                                            <% product.export_from_prepick | number %> <% product.base_unit_name %>
                                        </span>
                                        <span ng-if="form.type == 12">
                                            <% product.export_from_hold | number %> <% product.base_unit_name %>
                                        </span>
                                    </td>
                                    <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 4"><% product.total_inland_cost | number:0 %></td>
                                </tr>
                                <tr ng-repeat="warehouse in product.acc_warehouses" ng-if="product.qty > 0">
                                    <td class="td-width-150">
                                        <div class="d-flex">
                                            <select class="form-control" ng-model="warehouse.accounting_warehouse_id" disabled>
                                                <option value="">Chọn kho kế toán</option>
                                                <option ng-repeat="w in accounting_warehouses" value="<% w.id %>" ng-selected="w.id == warehouse.accounting_warehouse_id" title="<% w.full_name %>">
                                                    <% w.code %>
                                                </option>
                                            </select>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$index + '.acc_warehouses.' + $index + '.accounting_warehouse_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td><input class="form-control" ng-model="warehouse.qty" disabled /></td>
                                        <td ng-if="form.type == 9">
                                            <select class="select2 form-control"  ng-select2  ng-model="warehouse.account_has" disabled>
                                                <option value="">Tài khoản có</option>
                                                <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == warehouse.account_has"><% ac.name %></option>
                                            </select>
                                        </td>
                                    <td class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% warehouse.export_from_stock | number %> <% product.base_unit_name %></td>
                                    <td class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">
                                        <span ng-if="form.type != 12">
                                            <% warehouse.export_from_prepick | number %> <% product.base_unit_name %>
                                        </span>
                                        <span ng-if="form.type == 12">
                                            <% warehouse.export_from_hold | number %> <% product.base_unit_name %>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="(form.vat_percent > 0 || form.vat_percent_inland_cost > 0) && (form.is_sale || form.showAllocatedPrice)">
                                    <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Thành tiền</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra | number %></b></td>
                                    <td class="text-right" ng-if="form.status == 1"></td>
                                    <td class="text-right" ng-if="form.status == 1"><b><% form.sum_export_price | number %></b></td>
                                    <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                    <td class="text-right" ng-if="form.type == 4"><b><% form.sum_inland_cost_before_vat | number %></b></td>
                                </tr>
                                <tr ng-if="(form.vat_percent > 0 || form.vat_percent_inland_cost > 0) && (form.is_sale || form.showAllocatedPrice)">
                                    <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>VAT (<% form.vat_percent | number:2 %>%)</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra_vat | number %></b></td>
                                    <td class="text-right" ng-if="form.status == 1"></td>
                                    <td class="text-right" ng-if="form.status == 1"><b><% form.sum_amount_vat_cost | number %></b></td>
                                    <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                    <td class="text-right" ng-if="form.type == 4">
                                        <b>VAT(<% form.vat_percent_inland_cost %>%) &nbsp;&nbsp;&nbsp; <% form.vat_inland_cost | number:0 %></b>
                                    </td>
                                </tr>
                                <tr ng-if="form.products.length && (form.is_sale || form.showAllocatedPrice)">
                                    <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                    <td class="text-right" ng-if="form.status == 1"></td>
                                    <td class="text-right" ng-if="form.status == 1"><b><% (form.sum_export_price + form.sum_amount_vat_cost )| number:0 %></b></td>
                                    <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                    <td class="text-right" ng-if="form.type == 4"><b><% form.sum_inland_cost_after_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.products.length && form.type == 3">
                                    <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                </tr>

                                <tr ng-if="(form.sale_invoice_percent > 0 || form.sale_invoice > 0) && (form.is_sale || form.showAllocatedPrice) && form.type != 17">
                                    <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                    <td class="text-right"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                    <td class="text-right" ng-if="form.status == 1"></td>
                                    <td class="text-right" ng-if="form.status == 1"></td>
                                    <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                    <td class="text-right" ng-if="form.type == 4"></td>
                                </tr>
                                <tr ng-if="form.type == 17 && form.rebate_price > 0">
                                    <td colspan="8" class="text-center"><b>Chiết khấu</b></td>
                                    <td class="text-right"><b><% form.rebate_price | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.type == 17 && form.sale_invoice > 0">
                                    <td colspan="8" class="text-center"><b>Giảm giá</b></td>
                                    <td class="text-right"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <div ng-if="form.warehouse_export.id || form.product_export_request.id" class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border table-hover">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>ĐV tính</th>
                                        <th ng-if="form.is_sale">Giá niêm yết</th>
                                        <th ng-if="form.is_sale">Giảm giá</th>
                                        <th ng-if="form.showAllocatedPrice">Đơn giá bán</th>
                                        <th ng-if="form.showAllocatedPrice">Thành tiền bán</th>
                                        <th ng-if="form.type == 3">Đơn giá</th>
                                        <th ng-if="form.type == 3">Thành tiền</th>
                                        <th>SL đề nghị</th>
                                        <th>SL thực xuất</th>
                                        <th ng-if="!form.is_export_base_unit">ĐV cơ bản</th>
                                        <th ng-if="!form.is_export_base_unit">SL theo ĐV cơ bản</th>
                                        <th ng-if="form.type == 4">Chi phí</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in tab.products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.contract_product.product_name %></td>
                                        <td><% product.contract_product.model_name %></td>
                                        <td><% product.contract_product.code %></td>
                                        <td><% product.contract_product.unit_name %></td>
                                        <td class="text-right" ng-if="form.is_sale"><% product.contract_product.price | number:0 %></td>
                                        <td class="text-right" ng-if="form.is_sale"><% (product.discount_price) | number:0 %></td>
                                        <td class="text-right" ng-if="form.showAllocatedPrice"><% product.price_after_extra | number:0 %></td>
                                        <td class="text-right" ng-if="form.showAllocatedPrice"><% product.total_amount_after_extra | number:0 %></td>
                                        <td class="text-right" ng-if="form.type == 3"><% product.price | number:0 %></td>
                                        <td class="text-right" ng-if="form.type == 3"><% product.total_amount | number:0 %></td>
                                        <td class="text-center"><% product.request_qty | number %></td>
                                        <td class="text-center"><% product.qty | number %></td>
                                        <td ng-if="!form.is_export_base_unit"><% product.contract_product.base_unit_name %></td>
                                        <td class="text-center" ng-if="!form.is_export_base_unit"><% product.contract_product.export_qty | number:0 %></td>
                                        <td class="text-right" ng-if="form.type == 4"><% product.total_inland_cost | number:0 %></td>
                                    </tr>


                                    </tbody>
                                </table>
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
        <a href="{{ route('productExport.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('productExport.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ProductExportLotAccounting')
@include('partials.classes.warehouse.ProductExportLot')
@include('partials.classes.warehouse.ProductExportTabProduct')
@include('partials.classes.warehouse.ProductExportTab')
@include('partials.classes.warehouse.ProductExport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductExport(@json($data), {mode: 'show', scope: $scope});
    $scope.types = EXPORT_TYPES;
    $scope.payer_types = PAYER_TYPES;
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
    $scope.accounts_s = @json($account_s);
    // console.log($scope.accounting_warehouses);

    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);
    $scope.accounts = @json($accounts);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());

    @include('warehouse.product_exports.formJs')

})
</script>
@endsection
