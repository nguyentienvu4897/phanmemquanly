@include('partials.classes.customercare.CustomerCareQuestionDetail')
<script>
    class CustomerCareQuestion extends BaseClass {
        before(form) {
            this.no_set = [];
            this.questions = form.questions || [];
        }

        after(form) {

        }

        set questions(value) {
            this._questions = (value || []).map(val => new CustomerCareQuestionDetail(val, this));
        }

        get questions() {
            return this._questions;
        }

        addQuestion() {
            this._questions.push(new CustomerCareQuestionDetail({}, this));
        }

        removeQuestion(index) {
            this._questions.splice(index, 1);
        }

        get submit_data() {
            return {
                name: this.name,
                type: this.type,
                note: this.note,
                questions: this.questions.map(val => val.submit_data)
            }
        }

    }
</script>
