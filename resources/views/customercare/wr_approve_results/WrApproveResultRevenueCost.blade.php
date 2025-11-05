<script>
    class WrApproveResultRevenueCost extends WrAssignTaskRevenueCost {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
            if (!this.benefit_rate) this.benefit_rate = 1;
            if (!this._rate_effort_approve && this.is_completed) this._rate_effort_approve = this.rate_effort;
            if (!this.rate_effort_result) this.rate_effort_result = this.rate_effort_approve * this.benefit_rate;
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
                ...super.submit_data,
                is_completed: this.is_completed ? 1 : 0,
                benefit_rate: this.benefit_rate,
                rate_effort_approve: this.rate_effort_approve,
                rate_effort_result: this.rate_effort_result
            }
        }

    }
</script>
