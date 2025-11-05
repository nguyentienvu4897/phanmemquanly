<script>
    class WrApproveResultProduct extends WrAssignTaskProduct {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
            this.add_serial = this.serial ? 0 : 1;
            if (!this.benefit_rate) this.benefit_rate = 1;
            if (!this._rate_effort_approve && this.is_completed) this._rate_effort_approve = this.rate_effort;
            if (!this.rate_effort_result) this.rate_effort_result = this.rate_effort_approve * this.benefit_rate;
        }

        set items(value) {
            this._items = (value || []).map(val => new WrApproveResultProductItem(val, this));
        }

        get items() {
            return this._items || [];
        }

        set services(value) {
            this._services = (value || []).map(val => new WrApproveResultProductService(val, this));
        }

        get services() {
            return this._services || [];
        }

        set is_completed(value){
            if (this.qty == 0) {
                this._is_completed = false
            } else {
                this._is_completed = value
            }
        }

        get is_completed() {
            return this._is_completed;
        }

        get rate_effort_approve() {
            return this._rate_effort_approve || 0;
        }

        set rate_effort_approve(value){
            if (value > this.rate_effort) value = this.rate_effort;
            this._rate_effort_approve = value;
            this.rate_effort_result = this._rate_effort_approve * this.benefit_rate;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                is_completed: this._is_completed ? 1 : 0,
                serial_old: this.serial_old,
                rate_effort_approve: this._rate_effort_approve || 0,
                rate_effort_result: this.rate_effort_result,
                benefit_rate: this.benefit_rate,
            }
        }

    }
</script>
