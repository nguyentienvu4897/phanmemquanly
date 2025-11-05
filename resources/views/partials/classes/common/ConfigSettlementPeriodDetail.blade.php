<script>
    class ConfigSettlementPeriodDetail extends BaseChildClass{
        before(form) {

        }

        after(form) {

        }

        // canRemove () {
        //     if (moment(this.date_from, 'DD/MM/YYYY').format('YYYY-MM-DD')) {

        //     }
        // }

        get submit_data() {
            return {
                date_from: this.date_from,
                date_to: this.date_to
            }
        }
    }
</script>
