<script>
    class PaymentProfileJobRequestDetail extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        get submit_data() {
            return {
                name: this.name,
                status_result: this.status_result,
                word_stand: this.word_stand,
                sum_amount_rate_effort: this.sum_amount_rate_effort,
                sum_amount_rate_effort_suggest: this.sum_amount_rate_effort_suggest,
                sum_amount_rate_effort_approve: this.sum_amount_rate_effort_approve,
                approve_note: this.approve_note,
            }
        }

    }
</script>
