<script>
    class RevenueCollectionAgency extends BaseClass
    {
        before(form) {
            this.no_set = ['treasury_name', 'treasury_code'];
            if (!this.status) {
                this.status = 1;
            }
            this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
        }

        after(form) {
        }

        get treasury_name() {
            if (this.treasury_id) {
                return this.suppliers.find(val=> val.id == this.treasury_id).fullname;
            }
        }

        get treasury_code() {
            if (this.treasury_id) {
                return this.suppliers.find(val=> val.id == this.treasury_id).code;
            }
        }

        get submit_data() {
            return {
                id: this.id,
                revenue_unit_id: this.revenue_unit_id,
                revenue_unit_name: this.revenue_unit_name,
                revenue_unit_short_name: this.revenue_unit_short_name,
                revenue_unit_code: this.revenue_unit_code,
                treasury_id: this.treasury_id,
                treasury_name: this.treasury_name,
                treasury_code: this.treasury_code,
                status: this.status,
            }
        }
    }
</script>
