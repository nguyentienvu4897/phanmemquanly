<script>
    class WrAssignTaskAssembly extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
            if (!this.benefit_rate) this.benefit_rate = 1;
            if (!this._rate_effort_approve && this.is_completed) this._rate_effort_approve = this.rate_effort;
            if (!this.rate_effort_result) this.rate_effort_result = this.rate_effort_approve * this.benefit_rate;
        }

        get amount_rate_effort () {
            return this.qty * this.rate_effort;
        }

        set qty (value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
        }

        get qty () {
            return this._qty || 0;
        }

        get rate_effort_approve() {
            return this._rate_effort_approve || 0;
        }

        set rate_effort_approve(value){
            if (value > this.rate_effort) value = this.rate_effort;
            this._rate_effort_approve = value;
            this.rate_effort_result = this._rate_effort_approve * this.benefit_rate;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                qty: this.qty,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                rate_effort: this.rate_effort || 0,
                amount_rate_effort: this.amount_rate_effort || 0,
                serial: this.serial ?? null,
                rate_effort_approve: this._rate_effort_approve || 0,
                rate_effort_result: this.rate_effort_result,
                benefit_rate: this.benefit_rate,
                serial: this.serial || null,
                exportable_id: this.exportable_id || null,
                exportable_code: this.exportable_code || null,
                exportable_type: this.exportable_type || null,
            }
        }
    }
</script>
