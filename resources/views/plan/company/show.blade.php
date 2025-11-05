@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
   #search-product-table tr {
   cursor: pointer;
   }
   #search-product-table_wrapper .row:first-child {
   display: none;
   }
   .basic-table thead{
   position: sticky;
   top: 0; /* Don't forget this, required for the stickiness */
   box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
   z-index: 3 !important;
   }
   .basic-table .head-col-1 {
   min-width: 50px;
   position: sticky;
   left: 0;
   z-index: 1;
   box-shadow: 0 0 0 0;
   background-color: #fafafa;
   }
   .basic-table .head-col-2 {
   position: sticky;
   left: 50px;
   z-index: 1;
   box-shadow: 1 0 0 0;
   background-color: #fafafa;
   }
   .basic-table .head-col-3 {
   position: sticky;
   left: 130px;
   z-index: 1;
   box-shadow: 0 0 0 0;
   background-color: #fafafa;
   }
   .col-bold {
   border-bottom: 2px solid #d5a5a5 !important;
   }
   .custom-text-wrap {
   word-wrap: break-word !important;
   }
</style>
@endsection
@section('title')
Chi tiết Lập kế hoạch bán hàng của công ty
@endsection
@section('content')
<div ng-controller="Plan">
   <div class="row">
      <div class="col-md-12">
         <div class="card">
            <div class="card-block">
               <div class="row">
                  <div class="col-md-3">
                     <div class="form-group custom-group">
                        <label class="form-label required-label">Năm</label>
                        <select class="form-control select2-dynamic" ng-model="form.year" ng-disabled="isShow === 'edit' || isShow === 'show'">
                           <option ng-repeat="y in years" ng-value="y" ng-selected="form.year == y">
                              <% y %>
                           </option>
                        </select>
                     </div>
                  </div>
                  <div class="col-md-9">
                     <div class="form-group custom-group">
                        <label class="form-label required-label">Phòng ban</label>
                        <select class="form-control select2 department_id" multiple ng-model="form.department_id" ng-change="filterDepartment();" ng-disabled="isShow === 'edit' || isShow === 'show'">
                           <option value="<% d.department_id %>" ng-repeat="d in departments"ng-selected="arrayInclude(form.department_id, d.department_id)">
                              <% d.name %>
                           </option>
                        </select>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group custom-group">
                        <label class="form-label">Người lập</label>
                        <input class="form-control select2-dynamic"
                           ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_by"
                           />
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group custom-group">
                        <label class="form-label">Ngày lập</label>
                        <input class="form-control select2-dynamic"
                           ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_time"
                           />
                     </div>
                  </div>
                  <div  class="col-md-3">
                     <div class="form-group custom-group">
                        <label class="form-label">Trạng thái</label>
                        <input class="form-control select2-dynamic" ng-model="form.status_value"
                           ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="1"
                           />
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="card">
            <div class="card-block">
               <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                  <li class="nav-item">
                     <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab" href="#employees" ng-click="form.active_tab = 0"
                        role="tab" aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>" ng-class="{'text-danger': tabHasError('employees')}">
                     <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo phòng<span class="text-danger">(*)</span>
                     </a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" data-toggle="tab" href="#market" ng-click="market_tab()"
                        role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('market')}">
                     <i class="fa fa-exclamation-circle" ng-if="tabHasError('market')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo thị trường
                     </a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" data-toggle="tab" href="#market_month" ng-click="market_tab_month()"
                        role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('market_month')}">
                     <i class="fa fa-exclamation-circle" ng-if="tabHasError('market_month')" title="Vui lòng kiểm tra lại mục này"></i> Xem chi tiết theo tháng
                     </a>
                  </li>
               </ul>
               <div class="tab-content p-2 border">
                  <div class="tab-pane p-0 active" id="employees">
                     <div ng-if="loading.search">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                     </div>
                     <div ng-if="!(!loading.search && departments && departments.length)">
                        Chưa có dữ liệu
                     </div>
                     <div class="card-header d-flex justify-content-between">
                        <h4>Chi tiết</h4>
                        <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                           <div class="border-checkbox-group border-checkbox-group-primary">
                              <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                              <label class="border-checkbox-label m-0" for="expand">Show chi tiết</label>
                           </div>
                        </div>
                     </div>
                     <div class="table-responsive basic-table" ng-if="!loading.search && departments && departments.length">
                        <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                           <thead>
                              <tr>
                                 <th rowspan="2" ng-class="{ 'head-col-1': form.expand }">STT</th>
                                 <th rowspan="2" ng-class="{ 'head-col-2': form.expand }">Tháng
                                 </th>
                                 <th rowspan="2" ng-class="{ 'head-col-3': form.expand }">Tỉnh/TP <span class="text-danger">(*)</span></th>
                                 <th rowspan="2" class="td-width-200">Khách hàng <span class="text-danger">(*)</span></th>
                                 <th rowspan="2" class="td-width-150">Người liên hệ</th>
                                 <th rowspan="2" class="td-width-150">Phân loại khách</th>
                                 <th rowspan="2" class="space-normal td-width-100">DS tiêu chuẩn quyết toán
                                 </th>
                                 <th colspan="2" class="space-normal">Hợp đồng hàng hóa</th>
                                 <th colspan="2" class="space-normal">Hợp đồng dịch vụ</th>
                                 <th colspan="2" class="space-normal">Tổng cộng</th>
                              </tr>
                              <tr>
                                 <th class="td-width-50">SL</th>
                                 <th class="td-width-100">DS tiêu chuẩn</th>
                                 <th class="td-width-50">SL</th>
                                 <th class="td-width-100">DS tiêu chuẩn</th>
                                 <th class="td-width-50">SL</th>
                                 <th class="td-width-100">DS tiêu chuẩn</th>
                              </tr>
                              <tr>
                                 <th ng-class="{ 'head-col-1': form.expand }"></th>
                                 <th ng-class="{ 'head-col-2': form.expand }"></th>
                                 <th ng-class="{ 'head-col-3': form.expand }"></th>
                                 <th class="text-left" colspan="3"> Tổng cộng - <% form.total_number_employee %> nhân sự - <% form.total_number_employee_new %> nhân sự mới - <% form.number_province %> thị trường - <% form.sum_total_number_customer  %> khách - <% form.sum_total_number_customer_new  %> khách mới khai thác - <% form.sum_total_number_customer_common %> khách chung </th>
                                 <th class="text-right"><% form.sum_settlement_standard_value | my_number %></th>
                                 <th class="text-right"><% form.sum_order_quantity | my_number %></th>
                                 <th class="text-right"><% form.sum_standard_sale | my_number %></th>
                                 <th class="text-right"><% form.sum_service_quantity | my_number %></th>
                                 <th class="text-right"><% form.sum_service_standard_sale | my_number %></th>
                                 <th class="text-right"><% form.sum_total_quantity | my_number %></th>
                                 <th class="text-right"><% form.sum_total_standard_sale | my_number %></th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr ng-repeat-start="(dk, d) in form.departments">
                                 <td class="v-align-middle text-center" ng-class="{ 'head-col-1': form.expand }"><b><% ((current.page - 1) * 4 + 1) + dk %></b></td>
                                 <td ng-class="{ 'head-col-2': form.expand }"></td>
                                 <td ng-class="{ 'head-col-3': form.expand }"></td>
                                 <td  class="v-align-middle text-left" colspan="3"><b>
                                    <% d.department.name %> - <% d.number_employee_old + d.number_employee_new %> nhân sự - <% d.number_employee_new %> nhân sự mới  - <% d.number_province %> thị trường - <% d.sum_number_customer %> khách - <% d.sum_number_customer_new %> khách mới khai thác - <% d.sum_number_customer_common %> khách hàng chung</b>
                                 </td>
                                 <td class="v-align-middle text-right"><b><% d.settlement_standard_value == 0 ? '-' : (d.settlement_standard_value | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.order_quantity == 0 ? '-' : (d.order_quantity | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.standard_sale == 0 ? '-' : (d.standard_sale | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.service_quantity == 0 ? '-' : (d.service_quantity | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.service_standard_sale == 0 ? '-' : (d.service_standard_sale | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.total_quantity == 0 ? '-' : (d.total_quantity | my_number) %></b></td>
                                 <td class="v-align-middle text-right"><b><% d.total_standard_sale == 0 ? '-' : (d.total_standard_sale | my_number) %></b></td>
                              </tr>
                              <tr ng-if="form.expand">
                                 <td colspan="13" class="p-0 border-none"></td>
                              </tr>
                              <tr ng-if="form.expand" ng-repeat-start="(mk, m) in d.months">
                                 <td class="v-align-middle text-center col-bold head-col-1" rowspan="<% m.rowspan %>"><b><% dk + 1 %>.<% mk + 1 %></b></td>
                                 <td class="v-align-middle text-center col-bold head-col-2" rowspan="<% m.rowspan %>">
                                    Tháng <% m.month %> 
                                    <div style="color:blue"> (<% m.calculateTotalCustomers %> khách) </div>
                                 </td>
                                 <td colspan="9" class="p-0 border-none"></td>
                                 <td class="v-align-middle text-right" rowspan="<% m.rowspan %>"><% m.total_quantity == 0 ? '-' : (m.total_quantity | my_number) %></td>
                                 <td class="v-align-middle text-right" rowspan="<% m.rowspan %>"><% m.total_standard_sale == 0 ? '-' : (m.total_standard_sale | my_number) %></td>
                              </tr>
                              <tr ng-if="form.expand" ng-repeat-start="(pk, p) in m.provinces">
                                 <td class="v-align-middle head-col-3" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                    <% p.province.name %>
                                 </td>
                                 <td colspan="8" class="p-0 border-none"></td>
                              </tr>
                              <tr ng-if="form.expand" ng-repeat="(ck, c) in p.customers">
                                 <td class="v-align-middle custom-text-wrap" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                    <% (c.customer_code) ? c.customer_code + '-' + c.customer_name : c.customer_name %>
                                 </td>
                                 <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                    <% c.customer_contact %>
                                 </td>
                                 <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.customerContract() %></td>
                                 <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.settlement_standard_value == 0 ? '-' : (c.settlement_standard_value | my_number) %></td>
                                 <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.order_quantity == 0 ? '-' : (c.order_quantity | my_number) %></td>
                                 <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.standard_sale == 0 ? '-' : (c.standard_sale | my_number) %></td>
                                 <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.service_quantity == 0 ? '-' : (c.service_quantity | my_number) %></td>
                                 <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.service_standard_sale == 0 ? '-' : (c.service_standard_sale | my_number) %></td>
                              </tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                           </tbody>
                        </table>
                     </div>
                     <div class="text-right">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="4"
                           class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                        </ul>
                     </div>
                     <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['months']">
                     <strong><% errors['departments'][0] %></strong>
                     </span>
                  </div>
                  <div class="tab-pane p-0" id="market">
                     <div ng-if="loading.search">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                     </div>
                     <div ng-if="!(!loading.search && sales && sales.length)">
                        Chưa có dữ liệu
                     </div>
                     <div class="card-header d-flex justify-content-between">
                        <div></div>
                        <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                           <div class="border-checkbox-group border-checkbox-group-primary">
                              <input class="border-checkbox" type="checkbox" id="expand_market_tab"
                                 ng-model="form.expand_market_tab">
                              <label class="border-checkbox-label m-0" for="expand_market_tab">Show chi tiết</label>
                           </div>
                        </div>
                     </div>
                     <div class="table-responsive basic-table" ng-if="!loading.search && sales && sales.length">
                        <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                           <thead>
                              <tr>
                                 <th class="space-normal"rowspan="3">STT</th>
                                 <th class="space-normal"rowspan="3">Tỉnh/TP</th>
                                 <th class="space-normal"rowspan="3">Chỉ tiêu</th>
                                 <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                 <th class="space-normal" colspan="9">Tổng cộng</th>
                                 <th class="space-normal" colspan="6">Khách hãng</th>
                                 <th class="space-normal" colspan="6">Khách khác</th>
                              </tr>
                              <tr>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                 <th class="space-normal" colspan="3">Tổng cộng</th>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                              </tr>
                              <tr>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                              </tr>
                              <tr>
                                 <th rowspan="2" class="space-normal text-left">I</th>
                                 <th rowspan="2" class="space-normal text-left">Công ty</th>
                                 <th class="text-left"><b>Chỉ tiêu giao</b></th>
                                 <th class="text-right"><b> <b>-</b></b></th>
                                 <th class="text-right">
                                    <b><% summary.target_product_customer_number == 0 ? '-' : (summary.target_product_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.target_product_quantity_value == 0 ? '-' : (summary.target_product_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.target_service_customer_number == 0 ? '-' : (summary.target_service_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.target_service_quantity_value == 0 ? '-' : (summary.target_service_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.target_total_customer_number == 0 ? '-' : (summary.target_total_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.target_total_quantity_value == 0 ? '-' : (summary.target_total_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_target_product_customer_number == 0 ? '-' : (summary.manufacturer_target_product_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_target_product_quantity_value == 0 ? '-' : (summary.manufacturer_target_product_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_target_service_customer_number == 0 ? '-' : (summary.manufacturer_target_service_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_target_service_quantity_value == 0 ? '-' : (summary.manufacturer_target_service_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_target_product_customer_number == 0 ? '-' : (summary.diffrent_target_product_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_target_product_quantity_value == 0 ? '-' : (summary.diffrent_target_product_quantity_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_target_service_customer_number == 0 ? '-' : (summary.diffrent_target_service_customer_number|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b>-</b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_target_service_quantity_value == 0 ? '-' : (summary.diffrent_target_service_quantity_value|my_number) %></b>
                                 </th>
                              </tr>
                              <tr>
                                 <th class="text-left"><b>Tổng KH</b></th>
                                 <th class="text-right"><b> <b><% summary.settlement_standard_value == 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></th>
                                 <th class="text-right">
                                    <b><% summary.product_number_customer == 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.order_quantity == 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.standard_sale == 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_number_customer == 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_quantity == 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_standard_sale == 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_number_customer == 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_quantity == 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_standard_value == 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_number_customer == 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_order_quantity == 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_standard_sale == 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_number_customer == 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_quantity == 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_standard_sale == 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_number_customer == 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_order_quantity == 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_standard_sale == 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_number_customer == 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_quantity == 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_standard_sale == 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                 </th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr ng-repeat-start="(k, m) in sales">
                                 <td class="v-align-middle" rowspan="2"><b><% $index + 1 %></b></td>
                                 <td class="v-align-middle" rowspan="2"><b><% m.province_name %></b></td>
                                 <td class="text-left"><b>Chỉ tiêu giao</b></td>
                                 <td class="text-right"> <b>-</b></td>
                                 <td class="text-right">
                                    <b><% m.totals.target_product_customer_number == 0 ? '-' : (m.totals.target_product_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.target_product_quantity_value == 0 ? '-' : (m.totals.target_product_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.target_service_customer_number == 0 ? '-' : (m.totals.target_service_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.target_service_quantity_value == 0 ? '-' : (m.totals.target_service_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.target_total_customer_number == 0 ? '-' : (m.totals.target_total_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.target_total_quantity_value == 0 ? '-' : (m.totals.target_total_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.target_product_customer_number == 0 ? '-' : (m.manufacturer.target_product_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.target_product_quantity_value == 0 ? '-' : (m.manufacturer.target_product_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.target_service_customer_number == 0 ? '-' : (m.manufacturer.target_service_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.target_service_quantity_value == 0 ? '-' : (m.manufacturer.target_service_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.target_product_customer_number == 0 ? '-' : (m.diffrent.target_product_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.target_product_quantity_value == 0 ? '-' : (m.diffrent.target_product_quantity_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.target_service_customer_number == 0 ? '-' : (m.diffrent.target_service_customer_number|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b>-</b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.target_service_quantity_value == 0 ? '-' : (m.diffrent.target_service_quantity_value|my_number) %></b>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="text-left"><b>Tổng KH</b></td>
                                 <td class="text-right"> <b> <b><% m.totals.settlement_standard_value == 0 ? '-' : (m.totals.settlement_standard_value|my_number) %></b></b></td>
                                 <td class="text-right">
                                    <b><% m.totals.product_number_customer == 0 ? '-' : (m.totals.product_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.order_quantity == 0 ? '-' : (m.totals.order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.standard_sale == 0 ? '-' : (m.totals.standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.service_number_customer == 0 ? '-' : (m.totals.service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.service_quantity == 0 ? '-' : (m.totals.service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.service_standard_sale == 0 ? '-' : (m.totals.service_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.total_number_customer == 0 ? '-' : (m.totals.total_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.total_quantity == 0 ? '-' : (m.totals.total_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.totals.total_standard_value == 0 ? '-' : (m.totals.total_standard_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_number_customer == 0 ? '-' : (m.manufacturer.manufacturer_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_order_quantity == 0 ? '-' : (m.manufacturer.manufacturer_order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_standard_sale == 0 ? '-' : (m.manufacturer.manufacturer_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_service_number_customer == 0 ? '-' : (m.manufacturer.manufacturer_service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_service_quantity == 0 ? '-' : (m.manufacturer.manufacturer_service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer.manufacturer_service_standard_sale == 0 ? '-' : (m.manufacturer.manufacturer_service_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_number_customer == 0 ? '-' : (m.diffrent.diffrent_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_order_quantity == 0 ? '-' : (m.diffrent.diffrent_order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_standard_sale == 0 ? '-' : (m.diffrent.diffrent_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_service_number_customer == 0 ? '-' : (m.diffrent.diffrent_service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_service_quantity == 0 ? '-' : (m.diffrent.diffrent_service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent.diffrent_service_standard_sale == 0 ? '-' : (m.diffrent.diffrent_service_standard_sale|my_number) %></b>
                                 </td>
                              </tr>
                              <tr ng-repeat-start="(mk, mt) in m.months">
                                 <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                 <td class="v-align-middle text-center">Tháng <% mt.month %></td>
                                 <td class="v-align-middle text-center">-</td>
                                 <td class="text-right">
                                    <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.product_number_customer == 0 ? '-' : (mt.product_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_number_customer == 0 ? '-' : (mt.service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% (( mt.product_number_customer + mt.service_number_customer)|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.total_quantity == 0 ? '-' : (mt.total_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.total_standard_value == 0 ? '-' : (mt.total_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_number_customer == 0 ? '-' : (mt.manufacturer_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_number_customer == 0 ? '-' : (mt.manufacturer_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_number_customer == 0 ? '-' : (mt.diffrent_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_number_customer == 0 ? '-' : (mt.diffrent_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                 </td>
                              </tr>
                              <tr ng-if="form.expand_market_tab" ng-repeat-start="(ek, me) in mt.department_ids">
                                 <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                 <td class="v-align-middle"><% me.fullname %></td>
                                 <td class="v-align-middle text-center">-</td>
                                 <td class="text-right">
                                    <% me.settlement_standard_value == 0 ? '-' : (me.settlement_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.product_number_customer == 0 ? '-' : (me.product_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.order_quantity == 0 ? '-' : (me.order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.standard_sale == 0 ? '-' : (me.standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_number_customer == 0 ? '-' : (me.service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_quantity == 0 ? '-' : (me.service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_standard_sale == 0 ? '-' : (me.service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% (( me.product_number_customer + me.service_number_customer)|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.total_quantity == 0 ? '-' : (me.total_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.total_standard_value == 0 ? '-' : (me.total_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_number_customer == 0 ? '-' : (me.manufacturer_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_order_quantity == 0 ? '-' : (me.manufacturer_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_standard_sale == 0 ? '-' : (me.manufacturer_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_number_customer == 0 ? '-' : (me.manufacturer_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_quantity == 0 ? '-' : (me.manufacturer_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_standard_sale == 0 ? '-' : (me.manufacturer_service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_number_customer == 0 ? '-' : (me.diffrent_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_order_quantity == 0 ? '-' : (me.diffrent_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_standard_sale == 0 ? '-' : (me.diffrent_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_number_customer == 0 ? '-' : (me.diffrent_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_quantity == 0 ? '-' : (me.diffrent_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_standard_sale == 0 ? '-' : (me.diffrent_service_standard_sale|my_number) %>
                                 </td>
                              </tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="tab-pane p-0" id="market_month">
                     <div ng-if="loading.search">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                     </div>
                     <div ng-if="!(!loading.search && sales && sales.length)">
                        Chưa có dữ liệu
                     </div>
                     <div class="card-header d-flex justify-content-between">
                        <div></div>
                        <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                           <div class="border-checkbox-group border-checkbox-group-primary">
                              <input class="border-checkbox" type="checkbox" id="expand_market_tab_month"
                                 ng-model="form.expand_market_tab_month">
                              <label class="border-checkbox-label m-0" for="expand_market_tab_month">Show chi tiết</label>
                           </div>
                        </div>
                     </div>
                     <div class="table-responsive basic-table" ng-if="!loading.search && sales && sales.length">
                        <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                           <thead>
                              <tr>
                                 <th class="space-normal"rowspan="3">STT</th>
                                 <th class="space-normal"rowspan="3">Tháng</th>
                                 <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                 <th class="space-normal" colspan="9">Tổng cộng</th>
                                 <th class="space-normal" colspan="6">Khách hãng</th>
                                 <th class="space-normal" colspan="6">Khách khác</th>
                              </tr>
                              <tr>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                 <th class="space-normal" colspan="3">Tổng cộng</th>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                 <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                 <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                              </tr>
                              <tr>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                                 <th class="space-normal">SL khách</th>
                                 <th class="space-normal">SL HĐ</th>
                                 <th class="space-normal">DS tiêu chuẩn</th>
                              </tr>
                              <tr>
                                 <th class="space-normal text-left">I</th>
                                 <th class="space-normal text-left">Công ty</th>
                                 <th class="text-right"><b> <b><% summary.settlement_standard_value == 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></th>
                                 <th class="text-right">
                                    <b><% summary.product_number_customer == 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.order_quantity == 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.standard_sale == 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_number_customer == 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_quantity == 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.service_standard_sale == 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_number_customer == 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_quantity == 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.total_standard_value == 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_number_customer == 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_order_quantity == 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_standard_sale == 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_number_customer == 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_quantity == 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.manufacturer_service_standard_sale == 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_number_customer == 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_order_quantity == 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_standard_sale == 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_number_customer == 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_quantity == 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                 </th>
                                 <th class="text-right">
                                    <b><% summary.diffrent_service_standard_sale == 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                 </th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr ng-repeat-start="(k, m) in sales">
                                 <td class="v-align-middle"><b><% $index + 1 %></b></td>
                                 <td class="v-align-middle"><b>Tháng <% m.month %></b></td>
                                 <td class="text-right">
                                    <b><% m.settlement_standard_value == 0 ? '-' : (m.settlement_standard_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.product_number_customer == 0 ? '-' : (m.product_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.order_quantity == 0 ? '-' : (m.order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.standard_sale == 0 ? '-' : (m.standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.service_number_customer == 0 ? '-' : (m.service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.service_quantity == 0 ? '-' : (m.service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.service_standard_sale == 0 ? '-' : (m.service_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.total_number_customer == 0 ? '-' : (m.total_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.total_quantity == 0 ? '-' : (m.total_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.total_standard_value == 0 ? '-' : (m.total_standard_value|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_number_customer == 0 ? '-' : (m.manufacturer_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_order_quantity == 0 ? '-' : (m.manufacturer_order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_standard_sale == 0 ? '-' : (m.manufacturer_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_service_number_customer == 0 ? '-' : (m.manufacturer_service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_service_quantity == 0 ? '-' : (m.manufacturer_service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.manufacturer_service_standard_sale == 0 ? '-' : (m.manufacturer_service_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_number_customer == 0 ? '-' : (m.diffrent_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_order_quantity == 0 ? '-' : (m.diffrent_order_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_standard_sale == 0 ? '-' : (m.diffrent_standard_sale|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_service_number_customer == 0 ? '-' : (m.diffrent_service_number_customer|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_service_quantity == 0 ? '-' : (m.diffrent_service_quantity|my_number) %></b>
                                 </td>
                                 <td class="text-right">
                                    <b><% m.diffrent_service_standard_sale == 0 ? '-' : (m.diffrent_service_standard_sale|my_number) %></b>
                                 </td>
                              </tr>
                              <tr ng-repeat-start="(mk, mt) in m.provinces" style="color: blue">
                                 <td class="v-align-middle"><b><% k + 1 %>.<% mk + 1 %></b></td>
                                 <td class="v-align-middle"><b><% mt.province_name %></b></td>
                                 <td class="text-right">
                                    <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.product_number_customer == 0 ? '-' : (mt.product_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_number_customer == 0 ? '-' : (mt.service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% (( mt.product_number_customer + mt.service_number_customer)|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.total_quantity == 0 ? '-' : (mt.total_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.total_standard_value == 0 ? '-' : (mt.total_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_number_customer == 0 ? '-' : (mt.manufacturer_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_number_customer == 0 ? '-' : (mt.manufacturer_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_number_customer == 0 ? '-' : (mt.diffrent_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_number_customer == 0 ? '-' : (mt.diffrent_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                 </td>
                              </tr>
                              <tr ng-if="form.expand_market_tab_month" ng-repeat-start="(ek, me) in mt.department_ids">
                                 <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                 <td class="v-align-middle"><% me.fullname %></td>
                                 <td class="text-right">
                                    <% mt.settlement_standard_value == 0 ? '-' : (me.settlement_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.product_number_customer == 0 ? '-' : (me.product_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.order_quantity == 0 ? '-' : (me.order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.standard_sale == 0 ? '-' : (me.standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_number_customer == 0 ? '-' : (me.service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_quantity == 0 ? '-' : (me.service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.service_standard_sale == 0 ? '-' : (me.service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% (( me.product_number_customer + me.service_number_customer)|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.total_quantity == 0 ? '-' : (me.total_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.total_standard_value == 0 ? '-' : (me.total_standard_value|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_number_customer == 0 ? '-' : (me.manufacturer_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_order_quantity == 0 ? '-' : (me.manufacturer_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_standard_sale == 0 ? '-' : (me.manufacturer_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_number_customer == 0 ? '-' : (me.manufacturer_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_quantity == 0 ? '-' : (me.manufacturer_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.manufacturer_service_standard_sale == 0 ? '-' : (me.manufacturer_service_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_number_customer == 0 ? '-' : (me.diffrent_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_order_quantity == 0 ? '-' : (me.diffrent_order_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_standard_sale == 0 ? '-' : (me.diffrent_standard_sale|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_number_customer == 0 ? '-' : (me.diffrent_service_number_customer|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_quantity == 0 ? '-' : (me.diffrent_service_quantity|my_number) %>
                                 </td>
                                 <td class="text-right">
                                    <% me.diffrent_service_standard_sale == 0 ? '-' : (me.diffrent_service_standard_sale|my_number) %>
                                 </td>
                              </tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                              <tr ng-repeat-end></tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         @if ($objects->canApprove())
         <div class="card">
            <div class="card-header">
               <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
               <div class="form-group">
                  <label>Ghi chú</label>
                  <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                  <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                  <strong><% errors.approver_comment[0] %></strong>
                  </span>
               </div>
            </div>
         </div>
         @else
         <div class="card" ng-if="form.department_approver_comment || form.approver_comment">
            <div class="card-header">
               <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
               <div class="form-group" ng-if="form.approver_comment">
                  <label>BGĐ duyệt</label>
                  <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
               </div>
            </div>
         </div>
         @endIf
      </div>
   </div>
   @include('partials.modals.searchCustomer')
   @include('partials.modals.searchEmployee')
   @include('partials.modals.searchContact')
   <hr>
   <div class="text-right">
      @if ($objects->canApprove())
      <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
      <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
      <i ng-if="!loading.submit" class="fa fa-save"></i>
      Duyệt
      </button>
      <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
      <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
      <i ng-if="!loading.submit" class="fa fa-times"></i>
      Không duyệt
      </button>
      <a href="{{ route('plan_sale_company.forApprover') }}" class="btn btn-danger btn-cons">
      <i class="fa fa-remove"></i> Quay lại
      </a>
      @else
      @if ($objects->canEdit())
      <a href="{{ route('plan_sale_company.edit', $objects->id) }}" class="btn btn-info btn-cons">
      <i class="fa fa-pencil"></i> Sửa
      </a>
      @endIf
      <a href="{{ route('plan_sale_company.index') }}" class="btn btn-danger btn-cons">
      <i class="fa fa-remove"></i> Quay lại
      </a>
      @endIf
      @if ($objects->canCancelApprove())
      <button type="button" class="btn btn-danger btn-cons" ng-click="cancelApprove()" ng-disabled="loading.submit">
      <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
      <i ng-if="!loading.submit" class="fa fa-times"></i>
      Hủy duyệt
      </button>
      @endif
   </div>
   @include('plan.company.modal_company_edit')
</div>
@endsection
@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.plan.company.SalesCompanyPlanCustomer')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanProvince')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanMonth')
@include('partials.classes.plan.company.SalesCompanyEmployeePlan')
@include('partials.classes.plan.company.SalesCompanyPlan')
@include('partials.classes.plan.company.SalesCompanyDepartmentPlan')
@include('partials.classes.plan.company.SalesCompanyPlanMarketTab')
@include('partials.classes.plan.company.SalesCompanyMonthPlanMarketTab')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanMarketTab')
@include('partials.classes.plan.company.SalesEmployeePlan')
@include('partials.classes.plan.company.SalesEmployeeSubPlan')
@include('partials.classes.plan.company.SalesCompanyProvincePlanMarketTabMonth')
@include('partials.classes.plan.company.SalesCompanyMonthPlanMarketTabMonth')
@include('partials.classes.plan.company.SalesCompanyDepartmentPlanMarketTabMonth')
<script>
    angular.module("App").requires.push('ui.bootstrap');
   app.controller('Plan', function($scope, $http, $location, $sce) {
       $scope.form = new SalesCompanyPlan(@json($objects), {mode: 'edit', scope: $scope});
       $scope.years = @json($years);
       $scope.isShow = 'edit';
       $scope.departments = @json($departments);
       $scope.provinces = @json($provinces);
       $scope.created_by = @json($created_by);
       $scope.created_time = @json($created_time);
       $scope.current = {page: 1};
       $scope.total_items = {{ $totalPage }};
       $scope.per_page = 4;
       let draw = 0;
       @include('plan.company.formJs');
   
       $scope.cancelApprove = function() {
           swal({
               title: "Hủy kế hoạch bán hàng công ty",
               text: "Bạn có chắc chắn muốn thực hiện?",
               type: "warning",
               showCancelButton: true,
               confirmButtonClass: "btn-danger",
               confirmButtonText: "Xác nhận",
               cancelButtonText: "Hủy",
               closeOnConfirm: true,
               closeOnCancel: true
           }, function (isConfirm) {
               if (isConfirm) {
                   $scope.loading.submit = true;
                   $.ajax({
                       type: 'POST',
                       url: "{{ route('plan_sale_company.cancelApprove', $objects->id) }}",
                       headers: {
                           'X-CSRF-TOKEN': CSRF_TOKEN
                       },
   
                       success: function(response) {
                           if (response.success) {
                               toastr.success(response.message);
                               window.location.href = "{{ route('plan_sale_company.index') }}";
                           } else {
                               toastr.warning(response.message);
                               $scope.errors = response.errors;
                           }
                       },
                       error: function(err) {
                           toastr.error('Đã có lỗi xảy ra');
                       },
                       complete: function() {
                           $scope.loading.submit = false;
                           $scope.$applyAsync();
                       }
                   });
               }
           })
       }
       $scope.market_tab = function() {
           $scope.form.active_market_tab = 0;
           $scope.loading.search = true;
           let data = $scope.form.submit_data;
           $.ajax({
               type: 'POST',
               dataType: 'json',
               contentType: 'application/json',
               url: "{{ route('plan_sale_company.marketTab') }}",
               headers: {
                   'X-CSRF-TOKEN': CSRF_TOKEN
               },
               data: JSON.stringify(data),
               success: function(response) {
                   if (response.success) {
                       let dataArray = Object.values(response.data);
                       $scope.sales = dataArray.map(val => new SalesCompanyPlanMarketTab(val));
                       $scope.summary = response.summary;
                   } else {
                       toastr.warning(response.message);
                   }
               },
               error: function(err) {
                   $scope.loading.search = false;
                   toastr.error('Đã có lỗi xảy ra');
               },
               complete: function() {
                   $scope.loading.search = false;
                   $scope.$applyAsync();
               }
           });
       }
   
        $scope.market_tab_month = function() {
           $scope.form.active_market_tab = 0;
           $scope.loading.search = true;
           let data = $scope.form.submit_data;
           $.ajax({
               type: 'POST',
               dataType: 'json',
               contentType: 'application/json',
               url: "{{ route('plan_sale_company.marketTabMonth') }}",
               headers: {
                   'X-CSRF-TOKEN': CSRF_TOKEN
               },
               data: JSON.stringify(data),
               success: function(response) {
                   if (response.success) {
                       let dataArray = Object.values(response.data);
                       $scope.sales = dataArray.map(val => new SalesCompanyMonthPlanMarketTabMonth(val));
                       $scope.summary = response.summary;
                   } else {
                       toastr.warning(response.message);
                   }
               },
               error: function(err) {
                   $scope.loading.search = false;
                   toastr.error('Đã có lỗi xảy ra');
               },
               complete: function() {
                   $scope.loading.search = false;
                   $scope.$applyAsync();
               }
           });
       }
   
       $scope.save = function() {
           $scope.loading.submit = true;
           let data = $scope.detail.submit_data;
           $.ajax({
               type: 'POST',
               url: "{{ route('plan_sale_company.storePlanDetail') }}",
               headers: {
                   'X-CSRF-TOKEN': CSRF_TOKEN
               },
               data: data,
               success: function(response) {
                   if (response.success) {
                       toastr.success(response.message);
                       $scope.filter();
                       setTimeout(function() {
                       $("#modal-detail").modal('hide');
                   }, 1000);
                   } else {
                       toastr.warning(response.message);
                       $scope.errors = response.errors;
                   }
               },
               error: function(err) {
                   $scope.loading.submit = false;
                   toastr.error('Đã có lỗi xảy ra');
               },
               complete: function() {
                   $scope.loading.submit = false;
                   $scope.$applyAsync();
               }
           });
       }
   
       $scope.submit = function(status) {
           let data = {
               approver_comment: $scope.form.approver_comment,
               status: status
           };
           $scope.loading.submit = true;
           $.ajax({
               type: 'POST',
               dataType: 'json',
               contentType: 'application/json',
               url: "{{ route('plan_sale_company.approve', $objects->id) }}",
               headers: {
                   'X-CSRF-TOKEN': CSRF_TOKEN
               },
               data: JSON.stringify(data),
               success: function(response) {
                   if (response.success) {
                       toastr.success(response.message);
                       window.location.href = "{{ route('plan_sale_company.forApprover') }}";
                   } else {
                       toastr.warning(response.message);
                       $scope.errors = response.errors;
                   }
               },
               error: function(err) {
                   toastr.error('Đã có lỗi xảy ra');
               },
               complete: function() {
                   $scope.loading.submit = false;
                   $scope.$applyAsync();
               }
           });
       }
   
       $scope.pageChanged = function() {
           $scope.filterPagination($scope.current.page);
       };
   })
</script>
@endsection