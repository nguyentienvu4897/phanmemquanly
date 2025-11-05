
<script>
    class MarketPlanReportDepartment {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        set customer_number(value) {
            this._customer_number = value;
        }

        get customer_number() {
            return this._customer_number ? roundNumber(Number(this._customer_number)).toLocaleString('en') : '-';
        }

        set quotation_price(value) {
            this._quotation_price = value;
        }

        get quotation_price() {
            return this._quotation_price ? roundNumber(Number(this._quotation_price)).toLocaleString('en') : '-';
        }

        set quotation_quantity(value) {
            this._quotation_quantity = value;
        }

        get quotation_quantity() {
            return this._quotation_quantity ? roundNumber(Number(this._quotation_quantity)).toLocaleString('en') : '-';
        }

        get employee() {
            return this._employee || [];
        }

        set employee(value) {
            this._employee = (value || []).map(val => new MarketPlanReportEmployee(val, this));
        }

        //customer & employee
        set e_number_customer_common(value) {
            this._e_number_customer_common = parseInt(value);
        }

         get e_number_customer_common() {
            return this._e_number_customer_common ? roundNumber(Number(this._e_number_customer_common)).toLocaleString('en') : '-';
        }

        set e_number_customer_following(value) {
            this._e_number_customer_following = parseInt(value);
        }

        get e_number_customer_following() {
            return this._e_number_customer_following ? roundNumber(Number(this._e_number_customer_following)).toLocaleString('en') : '-';
        }

        set e_number_customer_new(value) {
            this._e_number_customer_new = parseInt(value);
        }

        get e_number_customer_new() {
            return this._e_number_customer_new ? roundNumber(Number(this._e_number_customer_new)).toLocaleString('en') : '-';
        }

        set e_number_employee_new(value) {
            this._e_number_employee_new = parseInt(value);
        }

        get e_number_employee_new() {
            return this._e_number_employee_new ? roundNumber(Number(this._e_number_employee_new)).toLocaleString('en') : '-';
        }

        set e_number_province(value) {
            this._e_number_province = parseInt(value);
        }

        get e_number_province() {
            return this._e_number_province ? roundNumber(Number(this._e_number_province)).toLocaleString('en') : '-';
        }

        set e_total_number_customer(value) {
            this._e_total_number_customer = parseInt(value);
        }

        get e_total_number_customer() {
            return this._e_total_number_customer ? roundNumber(Number(this._e_total_number_customer)).toLocaleString('en') : '-';
        }

        set e_total_number_employee(value) {
            this._e_total_number_employee = parseInt(value);
        }

        get e_total_number_employee() {
            return this._e_total_number_employee ? roundNumber(Number(this._e_total_number_employee)).toLocaleString('en') : '-';
        }

        set number_customer_common(value) {
            this._number_customer_common = parseInt(value);
        }

        get number_customer_common() {
            return this._number_customer_common ? roundNumber(Number(this._number_customer_common)).toLocaleString('en') : '-';
        }

        set number_customer_following(value) {
            this._number_customer_following = parseInt(value);
        }

        get number_customer_following() {
            return this._number_customer_following ? roundNumber(Number(this._number_customer_following)).toLocaleString('en') : '-';
        }

        set number_customer_new(value) {
            this._number_customer_new = parseInt(value);
        }

        get number_customer_new() {
            return this._number_customer_new ? roundNumber(Number(this._number_customer_new)).toLocaleString('en') : '-';
        }

        set number_employee_new(value) {
            this._number_employee_new = parseInt(value);
        }

        get number_employee_new() {
            return this._number_employee_new ? roundNumber(Number(this._number_employee_new)).toLocaleString('en') : '-';
        }

        set number_province(value) {
            this._number_province = parseInt(value);
        }

        get number_province() {
            return this._number_province ? roundNumber(Number(this._number_province)).toLocaleString('en') : '-';
        }

        set total_number_customer(value) {
            this._total_number_customer = parseInt(value);
        }

        get total_number_customer() {
            return this._total_number_customer ? roundNumber(Number(this._total_number_customer)).toLocaleString('en') : '-';
        }set e_number_customer_common(value) {
            this._e_number_customer_common = parseInt(value);
        }

         get e_number_customer_common() {
            return this._e_number_customer_common ? roundNumber(Number(this._e_number_customer_common)).toLocaleString('en') : '-';
        }

        set e_number_customer_following(value) {
            this._e_number_customer_following = parseInt(value);
        }

        get e_number_customer_following() {
            return this._e_number_customer_following ? roundNumber(Number(this._e_number_customer_following)).toLocaleString('en') : '-';
        }

        set e_number_customer_new(value) {
            this._e_number_customer_new = parseInt(value);
        }

        get e_number_customer_new() {
            return this._e_number_customer_new ? roundNumber(Number(this._e_number_customer_new)).toLocaleString('en') : '-';
        }

        set e_number_employee_new(value) {
            this._e_number_employee_new = parseInt(value);
        }

        get e_number_employee_new() {
            return this._e_number_employee_new ? roundNumber(Number(this._e_number_employee_new)).toLocaleString('en') : '-';
        }

        set e_number_province(value) {
            this._e_number_province = parseInt(value);
        }

        get e_number_province() {
            return this._e_number_province ? roundNumber(Number(this._e_number_province)).toLocaleString('en') : '-';
        }

        set e_total_number_customer(value) {
            this._e_total_number_customer = parseInt(value);
        }

        get e_total_number_customer() {
            return this._e_total_number_customer ? roundNumber(Number(this._e_total_number_customer)).toLocaleString('en') : '-';
        }

        set e_total_number_employee(value) {
            this._e_total_number_employee = parseInt(value);
        }

        get e_total_number_employee() {
            return this._e_total_number_employee ? roundNumber(Number(this._e_total_number_employee)).toLocaleString('en') : '-';
        }

        set number_customer_common(value) {
            this._number_customer_common = parseInt(value);
        }

        get number_customer_common() {
            return this._number_customer_common ? roundNumber(Number(this._number_customer_common)).toLocaleString('en') : '-';
        }

        set number_customer_following(value) {
            this._number_customer_following = parseInt(value);
        }

        get number_customer_following() {
            return this._number_customer_following ? roundNumber(Number(this._number_customer_following)).toLocaleString('en') : '-';
        }

        set number_customer_new(value) {
            this._number_customer_new = parseInt(value);
        }

        get number_customer_new() {
            return this._number_customer_new ? roundNumber(Number(this._number_customer_new)).toLocaleString('en') : '-';
        }

        set number_employee_new(value) {
            this._number_employee_new = parseInt(value);
        }

        get number_employee_new() {
            return this._number_employee_new ? roundNumber(Number(this._number_employee_new)).toLocaleString('en') : '-';
        }

        set number_province(value) {
            this._number_province = parseInt(value);
        }

        get number_province() {
            return this._number_province ? roundNumber(Number(this._number_province)).toLocaleString('en') : '-';
        }

        set total_number_customer(value) {
            this._total_number_customer = parseInt(value);
        }

        get total_number_customer() {
            return this._total_number_customer ? roundNumber(Number(this._total_number_customer)).toLocaleString('en') : '-';
        }

        //element
        set e_product_order_quantity(value) {
            this._e_product_order_quantity = parseInt(value);
        }

        get e_product_order_quantity() {
            return this._e_product_order_quantity ? roundNumber(Number(this._e_product_order_quantity)).toLocaleString('en') : '-';
        }

        set e_product_order_quantity_value(value) {
            this._e_product_order_quantity_value = parseInt(value);
        }

        get e_product_order_quantity_value() {
            return this._e_product_order_quantity_value ? roundNumber(Number(this._e_product_order_quantity_value)).toLocaleString('en') : '-';
        }

        set e_service_order_quantity(value) {
            this._e_service_order_quantity = parseInt(value);
        }

        get e_service_order_quantity() {
            return this._e_service_order_quantity ? roundNumber(Number(this._e_service_order_quantity)).toLocaleString('en') : '-';
        }

        set e_service_order_quantity_value(value) {
            this._e_service_order_quantity_value = parseInt(value);
        }

        get e_service_order_quantity_value() {
            return this._e_service_order_quantity_value ? roundNumber(Number(this._e_service_order_quantity_value)).toLocaleString('en') : '-';
        }

        set e_total_order_quantity(value) {
            this._e_total_order_quantity = parseInt(value);
        }

        get e_total_order_quantity() {
            return this._e_total_order_quantity ? roundNumber(Number(this._e_total_order_quantity)).toLocaleString('en') : '-';
        }

        set e_total_order_quantity_value(value) {
            this._e_total_order_quantity_value = parseInt(value);
        }

        get e_total_order_quantity_value() {
            return this._e_total_order_quantity_value ? roundNumber(Number(this._e_total_order_quantity_value)).toLocaleString('en') : '-';
        }

        //plan
        set product_order_quantity(value) {
            this._product_order_quantity = parseInt(value);
        }

        get product_order_quantity() {
            return this._product_order_quantity ? roundNumber(Number(this._product_order_quantity)).toLocaleString('en') : '-';
        }

        set product_order_quantity_value(value) {
            this._product_order_quantity_value = parseInt(value);
        }

        get product_order_quantity_value() {
            return this._product_order_quantity_value ? roundNumber(Number(this._product_order_quantity_value)).toLocaleString('en') : '-';
        }

        set service_order_quantity(value) {
            this._service_order_quantity = parseInt(value);
        }

        get service_order_quantity() {
            return this._service_order_quantity ? roundNumber(Number(this._service_order_quantity)).toLocaleString('en') : '-';
        }

        set service_order_quantity_value(value) {
            this._service_order_quantity_value = parseInt(value);
        }

        get service_order_quantity_value() {
            return this._service_order_quantity_value ? roundNumber(Number(this._service_order_quantity_value)).toLocaleString('en') : '-';
        }

        set total_order_quantity(value) {
            this._total_order_quantity = parseInt(value);
        }

        get total_order_quantity() {
            return this._total_order_quantity ? roundNumber(Number(this._total_order_quantity)).toLocaleString('en') : '-';
        }

        set total_order_quantity_value(value) {
            this._total_order_quantity_value = parseInt(value);
        }

        get total_order_quantity_value() {
            return this._total_order_quantity_value ? roundNumber(Number(this._total_order_quantity_value)).toLocaleString('en') : '-';
        }

        set e_commission_sale(value) {
            this._e_commission_sale = parseInt(value);
        }

        get e_commission_sale() {
            return this._e_commission_sale ? roundNumber(Number(this._e_commission_sale)).toLocaleString('en') : '-';
        }

        set e_commission_sale_settlement(value) {
            this._e_commission_sale_settlement = parseInt(value);
        }

        get e_commission_sale_settlement() {
            return this._e_commission_sale_settlement ? roundNumber(Number(this._e_commission_sale_settlement)).toLocaleString('en') : '-';
        }

        set e_revenue_contract(value) {
            this._e_revenue_contract = parseInt(value);
        }

        get e_revenue_contract() {
            return this._e_revenue_contract ? roundNumber(Number(this._e_revenue_contract)).toLocaleString('en') : '-';
        }

        set e_total_commission_sale_value(value) {
            this._e_total_commission_sale_value = parseInt(value);
        }

        get e_total_commission_sale_value() {
            return this._e_total_commission_sale_value ? roundNumber(Number(this._e_total_commission_sale_value)).toLocaleString('en') : '-';
        }

        set e_total_revenue_contract(value) {
            this._e_total_revenue_contract = parseInt(value);
        }

        get e_total_revenue_contract() {
            return this._e_total_revenue_contract ? roundNumber(Number(this._e_total_revenue_contract)).toLocaleString('en') : '-';
        }

        set e_wr_commission_sale(value) {
            this._e_wr_commission_sale = parseInt(value);
        }

        get e_wr_commission_sale() {
            return this._e_wr_commission_sale ? roundNumber(Number(this._e_wr_commission_sale)).toLocaleString('en') : '-';
        }

        set e_wr_revenue_contract(value) {
            this._e_wr_revenue_contract = parseInt(value);
        }

        get e_wr_revenue_contract() {
            return this._e_wr_revenue_contract ? roundNumber(Number(this._e_wr_revenue_contract)).toLocaleString('en') : '-';
        }

        set service_quantity(value) {
            this._service_quantity = parseInt(value);
        }

        get service_quantity() {
            return this._service_quantity ? roundNumber(Number(this._service_quantity)).toLocaleString('en') : '-';
        }

        set service_quantity_value(value) {
            this._service_quantity_value = parseInt(value);
        }

        get service_quantity_value() {
            return this._service_quantity_value ? roundNumber(Number(this._service_quantity_value)).toLocaleString('en') : '-';
        }

        set service_standard_sale(value) {
            this._service_standard_sale = parseInt(value);
        }

        get service_standard_sale() {
            return this._service_standard_sale ? roundNumber(Number(this._service_standard_sale)).toLocaleString('en') : '-';
        }

        set settlement_standard_value(value) {
            this._settlement_standard_value = parseInt(value);
        }

        get settlement_standard_value() {
            return this._settlement_standard_value ? roundNumber(Number(this._settlement_standard_value)).toLocaleString('en') : '-';
        }

        set standard_sale(value) {
            this._standard_sale = parseInt(value);
        }

        get standard_sale() {
            return this._standard_sale ? roundNumber(Number(this._standard_sale)).toLocaleString('en') : '-';
        }

        set total_commission_sale(value) {
            this._total_commission_sale = parseInt(value);
        }

        get total_commission_sale() {
            return this._total_commission_sale ? roundNumber(Number(this._total_commission_sale)).toLocaleString('en') : '-';
        }

        set total_quantity(value) {
            this._total_quantity = parseInt(value);
        }

        get total_quantity() {
            return this._total_quantity ? roundNumber(Number(this._total_quantity)).toLocaleString('en') : '-';
        }

        set total_quantity_value(value) {
            this._total_quantity_value = parseInt(value);
        }

        get total_quantity_value() {
            return this._total_quantity_value ? roundNumber(Number(this._total_quantity_value)).toLocaleString('en') : '-';
        }

        set total_standard_sale(value) {
            this._total_standard_sale = parseInt(value);
        }

        get total_standard_sale() {
            return this._total_standard_sale ? roundNumber(Number(this._total_standard_sale)).toLocaleString('en') : '-';
        }

        set e_number_contract(value) {
            this._e_number_contract = parseInt(value);
        }

        get e_number_contract() {
            return this._e_number_contract ? roundNumber(Number(this._e_number_contract)).toLocaleString('en') : '-';
        }

        set e_number_wr_contract(value) {
            this._e_number_wr_contract = parseInt(value);
        }

        get e_number_wr_contract() {
            return this._e_number_wr_contract ? roundNumber(Number(this._e_number_wr_contract)).toLocaleString('en') : '-';
        }

        set e_total_contract_quantity(value) {
            this._e_total_contract_quantity = parseInt(value);
        }

        get e_total_contract_quantity() {
            return this._e_total_contract_quantity ? roundNumber(Number(this._e_total_contract_quantity)).toLocaleString('en') : '-';
        }

        set order_quantity(value) {
            this._order_quantity = parseInt(value);
        }

        get order_quantity() {
            return this._order_quantity ? roundNumber(Number(this._order_quantity)).toLocaleString('en') : '-';
        }

        set order_quantity_value(value) {
            this._order_quantity_value = parseInt(value);
        }

        get order_quantity_value() {
            return this._order_quantity_value ? roundNumber(Number(this._order_quantity_value)).toLocaleString('en') : '-';
        }

        get total_number() {
            return this.employee.reduce((acc, cur) => {
                return acc + cur.total_number;
            }, 0)
        }
    }
</script>
