<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Số hợp đồng</label>
                            <div class="form-control">
                                <span ng-bind-html="trustAsHtml(form.contract_link)"></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.customer_id[0] %></strong>
                            </span>
                        </div>

                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng thực hiện</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                       value="<% form.imp_department.code %> - <% form.imp_department.name %>" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng hỗ trợ</label>
                            <div class="form-control">
                                <span ng-repeat="(dk, d) in form.departments track by $index">
                                    <% d.code %> - <% d.name %> <% (form.departments.length > 1 && (dk+1) != form.departments.length) ? ',' : ''%>
                                </span>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Gửi tới công ty</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                       value="<% form.company_support_name %>" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại tiền</label>
                            <select class="form-control" ng-model="form.type_money_id" disabled>
                                <option value="">Loại tiền</option>
                                <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.type_money_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_money_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                                <div class="form-group custom-group">
                            <label class="form-label required-label">Tỷ giá</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Tỷ giá"
                                        ng-model="form.exchange_rate" ng-disabled="form.type_money_id == 1">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button"><% form.currency_name %></button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.exchange_rate[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Diễn giải</label>
                            <input type="text" class="form-control" placeholder="Diễn giải..." ng-model="form.note" ng-disabled="show" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-block" >
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#phoi_hop_kinh_doạnh" role="tab" aria-expanded="true">
                        Phối hợp kinh doanh
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan_chi_tiet"role="tab" aria-expanded="false">
                        Hạch toán chi tiết
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active " id="phoi_hop_kinh_doạnh">
                        <div class="card-block mb-5 basic-table">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Nội dung</th>
                                        <th>Số tiền </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td>
                                            Doanh thu
                                        </td>
                                        <td  class="text-right">
                                            <% form.revenue | my_number %>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">2</td>
                                        <td>
                                            Giá vốn
                                        </td>
                                        <td class="text-right">
                                            <% form.cost | my_number %>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">3</td>
                                        <td>
                                            Thưởng năng suất tháng
                                        </td>
                                        <td class="text-right">
                                            <% form.monthly_bonus | my_number %>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">4</td>
                                        <td>
                                            Thưởng năng suất quý
                                        </td>
                                        <td class="text-right">
                                            <% form.quarterly_bonus | my_number %>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">5</td>
                                        <td>
                                            Qũy rủi ro phòng
                                        </td>
                                        <td class="text-right">
                                            <% form.risk_fund_amount | my_number %>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">6</td>
                                        <td>
                                            <b>Tổng cộng</b>
                                        </td>
                                        <td class="text-right">
                                        <b> <% form.total  | my_number %> </b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hach_toan_chi_tiet">
                        <div class="card-block mb-5 basic-table">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-200">Đối tượng hạch toán</th>
                                        <th>Số tiền </th>
                                        <th class="td-width-150">Vụ việc </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr  ng-repeat="(ak, a) in form.accounting">
                                        <td class="text-center"><% ak + 1 %></td>
                                        <td class="td-width-200">
                                            <% a.name %>
                                        </td>
                                        <td class="text-right">
                                            <% a.monney | my_number %>
                                        </td>
                                        <td class="td-width-150">
                                            <% a.work_name %>
                                        </td>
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
