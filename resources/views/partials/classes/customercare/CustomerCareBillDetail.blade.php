@include('partials.classes.customercare.CustomerCareBillDetailAnswer')

<script>
    class CustomerCareBillDetail extends BaseChildClass {

        before(form) {
            this.questions = {};
            this.details = form.details || [];
        }

        after(form) {

        }

        set details(value) {
            this._details= (value || []).map(val => new CustomerCareBillDetailAnswer(val, this));
        }

        get details() {
            return this._details;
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
                question_id: this.question_id,
                // answer: this.answer,
                // type_answer: this.type_answer,
                details: this.details.map(val => val.submit_data)

            }
        }

    }
</script>
