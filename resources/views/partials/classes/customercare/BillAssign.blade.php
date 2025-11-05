<script>
    class BillAssign extends BaseClass {
        before(form) {
            this.no_set = []
        }

        after(form) {
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                deadline: this.deadline,
                job: this.job,
            }
        }

    }
</script>
