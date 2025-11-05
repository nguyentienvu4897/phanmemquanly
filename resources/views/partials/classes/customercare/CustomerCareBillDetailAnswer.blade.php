<script>
    class CustomerCareBillDetailAnswer extends BaseChildClass {

        before(form) {
            this.details = {};
        }

        after(form) {

        }

        get answer() {

            return this._answer;
        }

        set answer(value) {
            if(this.type_answer == 1  || this.type_answer == 2) {
                this._answer =  Number(value);
            } else {
                this._answer = value;
            }
        }

        get submit_data() {
            return {
                customer_care_bill_detail_id: this.customer_care_bill_detail_id,
                answer: this.answer,
                type_answer: this.type_answer,
            }
        }

    }
</script>
