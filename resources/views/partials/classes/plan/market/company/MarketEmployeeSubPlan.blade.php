<script>
    class MarketEmployeeSubPlan {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set product_order_quantity (value) {
            this._product_order_quantity = value ? parseNumberString(value) : 0;
        }

        get product_order_quantity () {
            return this._product_order_quantity ? roundNumber(this._product_order_quantity).toLocaleString('en') : '';
        }

        set product_order_quantity_value (value) {
            this._product_order_quantity_value = value ? parseNumberString(value).toLocaleString('en') : 0;
        }

        get product_order_quantity_value () {
            return this._product_order_quantity_value ? roundNumber(this._product_order_quantity_value).toLocaleString('en') : '';
        }

        set service_order_quantity (value) {
            this._service_order_quantity = value ? parseNumberString(value) : 0;
        }

        get service_order_quantity () {
            return this._service_order_quantity ? roundNumber(this._service_order_quantity).toLocaleString('en') : '';
        }

        set service_order_quantity_value (value) {
            this._service_order_quantity_value = value ? parseNumberString(value).toLocaleString('en') : 0;
        }

        get service_order_quantity_value () {
            return this._service_order_quantity_value ? roundNumber(this._service_order_quantity_value).toLocaleString('en') : '';
        }

        get quantity_total() {
            return roundNumber(this.service_order_quantity) + roundNumber(this.product_order_quantity);
        }

        get quantity_value_total() {
            return roundNumber(this.product_order_quantity_value) + roundNumber(this.service_order_quantity_value);
        }

        get submit_data() {
            return {
                market_employee_plan_customer_id: this.id,
                product_order_quantity: roundNumber(this.product_order_quantity) || '',
                product_order_quantity_value: roundNumber(this.product_order_quantity_value) || '',
                service_order_quantity: roundNumber(this.service_order_quantity) || '',
                service_order_quantity_value: roundNumber(this.service_order_quantity_value) || '',
                b_product_order_quantity: roundNumber(this.b_product_order_quantity) || '',
                b_product_order_quantity_value: roundNumber(this.b_product_order_quantity_value) || '',
                b_service_order_quantity: roundNumber(this.b_service_order_quantity) || '',
                b_service_order_quantity_value: roundNumber(this.b_service_order_quantity_value) || '',
            }
        }
    }
</script>
