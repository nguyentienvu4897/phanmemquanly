<script>
    class CustomerCareQuestionDetail extends BaseChildClass {

        before(form) {
            this.questions = {};
        }

        after(form) {

        }

        get type_answer_1() {
            return this._type_answer_1;
        }

        set type_answer_1(value) {
            this._type_answer_1 = !!value;
        }

        get type_answer_2() {
            return this._type_answer_2;
        }

        set type_answer_2(value) {
            this._type_answer_2 = !!value;
        }

        get type_answer_3() {
            return this._type_answer_3;
        }

        set type_answer_3(value) {
            this._type_answer_3 = !!value;
        }

        get submit_data() {
            return {
                id:this.id,
                content: this.content,
                type_answer_1: this.type_answer_1 ? 1 : 0,
                type_answer_2: this.type_answer_2 ? 1 : 0,
                type_answer_3: this.type_answer_3 ? 1 : 0,
            }
        }

    }
</script>
