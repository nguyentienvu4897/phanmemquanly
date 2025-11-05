<script>
    class WrApproveResultP3Work extends WrAssignTaskP3Work {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
            if ((!this._rate_effort_approve || this._rate_effort_approve == 0) && this.is_completed) this._rate_effort_approve = this.rate_effort;
            console.log(this._rate_effort_approve);
        }

        get rate_effort_approve() {
            return this._rate_effort_approve || 0;
        }

        set rate_effort_approve(value){
            if (value > this.rate_effort) value = this.rate_effort;
            this._rate_effort_approve = value;
        }

        get submit_data() {
            return {
                ...super.submit_data,
                is_completed: this.is_completed ? 1 : 0,
                rate_effort_approve: this._rate_effort_approve || 0
            }
        }
    }
</script>
