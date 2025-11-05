<script>
    class ManufactureKpiOrder extends BaseChildClass {

        before(form) {
            this.no_set = ['sum_date'];
        }

        get sum_date () {
            return (this.date_contract || 0) + (this.date_delivery_inland || 0) + (this.date_delivery_foreign || 0) + (this.date_expected_port || 0) + (this.date_expected_time || 0);
        }

        get submit_data() {
            return {
                method: this.method,
				date_contract: this.date_contract,
				date_delivery_inland: this.date_delivery_inland,
				date_delivery_foreign: this.date_delivery_foreign,
				date_expected_port: this.date_expected_port,
				date_expected_time: this.date_expected_time,
                sum_date: this.sum_date
            }
        }
    }
</script>
