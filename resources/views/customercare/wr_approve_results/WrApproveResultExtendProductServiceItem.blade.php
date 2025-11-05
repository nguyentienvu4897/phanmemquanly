<script>
    class WrApproveResultExtendProductServiceItem extends WrAssignTaskExtendProductServiceItem {

        get submit_data () {
            return {
                ...super.submit_data,
                is_completed: this.is_completed ? 1 : 0,
                delivery_customer_qty: this.delivery_customer_qty
            }
        }
    }
</script>
