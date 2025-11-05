<script>
    class ContractDeliveryManage {
        constructor(form, scope) {
        	this.no_set = [];
            this.scope = scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new ContractDeliveryManageDetail(val, this));
        }

        get delivery_cost() {
            return this._delivery_cost || 0;
        }

        set delivery_cost(value) {
            this._delivery_cost = Number(value);
        }

        get sum_company() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.payer_company_amount || 0);
            }, 0)
        }

        get sum_employee() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.payer_employee_amount || 0);
            }, 0)
        }

        get sum_cost() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.total_cost_transition;
            }, 0)
        }

        get sum_km() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.warehouse_export.total_km_actual);
            }, 0)
        }

        get diff() {
            return this.delivery_cost - this.sum_cost;
        }
    }
</script>
