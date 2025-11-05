<table class="table table-bordered">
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
    <tr ng-repeat="a in form.accounting track by $index"  ng-class="{'odd': a.group_number % 2 === 0}">
        <td class="text-left"><% a.account.name %></td>
        <td class="text-left"><% a.account.identify_number %></td>
        <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
        <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>

        <td class="text-left v-align-middle">
            <span ng-if="a.customer_id"><% a.customer.code %></span>
            <span ng-if="a.employee_id"><% a.employee.info.code %></span>
            <span ng-if="a.product_id"><% a.product.code %></span>
            <span ng-if="a.supplier_id"><% a.supplier.code %></span>
            <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
            <span ng-if="a.service_accounting_item_id"><% a.service_accounting_item.service_code %></span>
            <span ng-if="a.service_accounting_cost_id"><% a.service_accounting_cost.code %></span>
        </td>
        <td class="text-left v-align-middle">
            <span ng-if="a.customer_id"><% a.customer.fullname %></span>
            <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
            <span ng-if="a.product_id"><% a.product.name %></span>
            <span ng-if="a.supplier_id"><% a.supplier.fullname %></span>
            <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
            <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
            <span ng-if="a.service_accounting_item_id"><% a.service_accounting_item.service_name %> - <% a.service_accounting_item.service_level_name %></span>
            <span ng-if="a.service_accounting_cost_id"><% a.service_accounting_cost.name %></span>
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
