<script>
    class BillCommissionSettlementMonthContract extends BaseChildClass {

        before(form) {
            this.no_set = []
        }

        after(form) {

        }

        get submit_data() {
            return {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contractable_code: this.contractable_code,
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                exportable_id: this.exportable_id,
                exportable_type: this.exportable_type,
                exportable_code: this.exportable_code,
                exportable_date_accounting: this.exportable_date_accounting,
                exportable_request_id: this.exportable_request_id,
                exportable_request_code: this.exportable_request_code,
                commission_month: this.commission_month,
                contract_type: this.contract_type
            }
        }
    }
</script>
