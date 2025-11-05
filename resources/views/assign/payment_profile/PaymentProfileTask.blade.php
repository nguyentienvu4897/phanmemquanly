<script>
    class PaymentProfileTask extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        set coefficient_satisfy(value) {
            this._coefficient_satisfy = value
        }

        get coefficient_satisfy() {
            return this._coefficient_satisfy;
        }

        get submit_data() {
            return {
                wr_assign_task_id: this.wr_assign_task_id,
                word_stand: this.word_stand,
                places: this.places,
                coefficient_reality: this.coefficient_reality,
                coefficient_satisfy: this.coefficient_satisfy,
            }
        }

    }
</script>
