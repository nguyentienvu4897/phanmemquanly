<script>
    class WrApproveResultExtendProductService extends WrAssignTaskExtendProductService {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
            if (!this._rate_effort_approve && this.is_completed) this._rate_effort_approve = this.rate_effort;
            if (!this.rate_effort_result) this.rate_effort_result = this.rate_effort_approve * this.benefit_coefficient;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WrApproveResultExtendProductServiceItem(val, this));
        }

        set is_completed(value) {
            if (this.qty == 0) {
                this._is_completed = false;
            } else {
                this._is_completed = value;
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
            this.rate_effort_result = this._rate_effort_approve * this.benefit_coefficient;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                note_approve_result: this.note_approve_result,
                note_import_result: this.note_import_result,
                is_completed: this._is_completed ? 1 : 0,
                attachment: this.attachment,
                benefit_coefficient: this.benefit_coefficient,
                rate_effort_approve: this._rate_effort_approve || 0,
                rate_effort_result: this.rate_effort_result,
            }
        }
    }
</script>
