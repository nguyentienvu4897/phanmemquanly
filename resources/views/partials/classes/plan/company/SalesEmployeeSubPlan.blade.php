<script>
    class SalesEmployeeSubPlan {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set settlement_standard_value (value) {
            this._settlement_standard_value = value ? parseNumberString(value) : 0;
        }

        get settlement_standard_value () {
            return this._settlement_standard_value ? roundNumber(this._settlement_standard_value).toLocaleString('en') : '';
        }

        set order_quantity(value) {
            this._order_quantity = value ? parseNumberString(value) : '';
        }

        get order_quantity() {
            return this._order_quantity ? roundNumber(this._order_quantity).toLocaleString('en') : '';
        }

        set order_quantity_value(value) {
            this._order_quantity_value = value ? parseNumberString(value) : '';
        }

        get order_quantity_value() {
            return this._order_quantity_value ? roundNumber(this._order_quantity_value).toLocaleString('en') : '';
        }

        set standard_sale(value) {
            this._standard_sale = value ? parseNumberString(value) : '';
        }

        get standard_sale() {
            return this._standard_sale ? roundNumber(this._standard_sale).toLocaleString('en') : '';
        }

        set service_quantity(value) {
            this._service_quantity = value ? parseNumberString(value) : '';
        }

        get service_quantity() {
            return this._service_quantity ? roundNumber(this._service_quantity).toLocaleString('en') : '';
        }

        set service_quantity_value(value) {
            this._service_quantity_value = value ? parseNumberString(value) : '';
        }

        get service_quantity_value() {
            return this._service_quantity_value ? roundNumber(this._service_quantity_value).toLocaleString('en') :'';
        }

        set service_standard_sale(value) {
            this._service_standard_sale = value ? parseNumberString(value) : '';
        }

        get service_standard_sale() {
            return this._service_standard_sale ? roundNumber(this._service_standard_sale).toLocaleString('en') : '';
        }

        get cal_total_quantity(){
            return roundNumber(this.order_quantity) + roundNumber(this.service_quantity);
        }

        get cal_total_contract_value(){
            return roundNumber(this.order_quantity_value) + roundNumber(this.service_quantity_value);
        }

        get cal_total_standard_value(){
            return roundNumber(this.standard_sale) + roundNumber(this.service_standard_sale);
        }

        get submit_data() {
            return {
                sale_employee_plan_customer_id: this.id,
                order_quantity: roundNumber(this.order_quantity) || '',
                order_quantity_value: roundNumber(this.order_quantity_value) || '',
                standard_sale: roundNumber(this.standard_sale) || '',
                service_quantity: roundNumber(this.service_quantity) || '',
                service_quantity_value: roundNumber(this.service_quantity_value) || '',
                service_standard_sale: roundNumber(this.service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.settlement_standard_value) || '',
                total_quantity:roundNumber(this.cal_total_quantity) || '',
                total_quantity_value:roundNumber(this.cal_total_contract_value) || '',
                total_standard_value:roundNumber(this.cal_total_standard_value) || '',
                b_order_quantity: roundNumber(this.b_order_quantity) || '',
                b_order_quantity_value: roundNumber(this.b_order_quantity_value) || '',
                b_standard_sale: roundNumber(this.b_standard_sale) || '',
                b_service_quantity: roundNumber(this.b_service_quantity) || '',
                b_service_quantity_value: roundNumber(this.b_service_quantity_value) || '',
                b_service_standard_sale: roundNumber(this.b_service_standard_sale) || '',
                b_total_quantity: roundNumber(this.b_total_quantity) || '',
                b_total_quantity_value: roundNumber(this.b_total_quantity_value) || '',
                b_total_standard_sale: roundNumber(this.b_total_standard_sale) || '',
                b_settlement_standard_value: roundNumber(this.b_settlement_standard_value) || '',
            }
        }
    }
</script>
