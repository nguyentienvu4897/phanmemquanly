<script>
    class EmployeeDeliveryPaymentDetailTrip {
        constructor(object, parent) {
        	this.no_set = ['total_cost', 'approved_payer_employee_amount', 'approved_payer_company_amount'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._approved_payer_employee_amount = Number(object.approved_payer_employee_amount);
                this._approved_payer_company_amount = Number(object.approved_payer_company_amount);
            }
        }

        get total_cost() {
            return Number(this.payer_employee_amount) + Number(this.payer_company_amount);
        }

        get approved_payer_employee_amount() {
            return this._approved_payer_employee_amount ? this._approved_payer_employee_amount.toLocaleString('en') : 0;
        }

        set approved_payer_employee_amount(value) {
            value = parseNumberString(value);
            if (value > this.total_cost) value = this.total_cost;
            this._approved_payer_employee_amount = value;
            this._approved_payer_company_amount = this.total_cost - value;
        }

        get approved_payer_company_amount() {
            return this._approved_payer_company_amount ? this._approved_payer_company_amount.toLocaleString('en') : 0;
        }

        set approved_payer_company_amount(value) {
            value = parseNumberString(value);
            if (value > this.total_cost) value = this.total_cost;
            this._approved_payer_company_amount = value;
            this._approved_payer_employee_amount = this.total_cost - value;
        }

        get approve_data() {
            return {
                id: this.id,
                approved_payer_employee_amount: this._approved_payer_employee_amount || 0,
                approved_payer_company_amount: this._approved_payer_company_amount || 0,
                note: this.note
            }
        }
    }
</script>
