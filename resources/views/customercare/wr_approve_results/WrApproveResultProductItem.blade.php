<script>
    class WrApproveResultProductItem extends WrAssignTaskProductItem {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
        }
        
        get submit_data () {
            return {
                ...super.submit_data,
                delivery_customer_qty: this.delivery_customer_qty,
                note_approve_result: this.note_approve_result,
                note_import_result: this.note_import_result,
                is_completed: this.is_completed ? 1 : 0
            }
        }
    }
</script>
