@include('partials.classes.customercare.CustomerCareBillDetail')

<script>
    class CustomerCareBill extends BaseClass {
        before(form) {
            this.no_set = [];
            this.questions = form.questions || [];
        }

        after(form) {

        }

        set questions(value) {
            this._questions = (value || []).map(val => new CustomerCareBillDetail(val, this));
        }

        get questions() {
            return this._questions;
        }

        get customer_rate() {
            return this._customer_rate;
        }

        set customer_rate(value) {
            this._customer_rate = value ? Number(value) : '';
        }


        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_care_type: this.customer_care_type,
                customer_care_question_id: this.customer_care_question_id,
                customer_rate: this.customer_rate,
                customer_idea: this.customer_idea,
                customer_feedback: this.customer_feedback,
                questions: this.questions.map(val => val.submit_data)
            }
        }


    }
</script>
