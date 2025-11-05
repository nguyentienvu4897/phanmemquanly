@include('partials.classes.common.ConfigSettlementPeriodDetail')
<script>
    class ConfigSettlementPeriod extends BaseClass{
        before(form) {

        }

        after(form) {

        }

        set period(value){
            this._period = new ConfigSettlementPeriodDetail(value, this);
        }

        get period(){

        }

        get submit_data() {
            return {

            }
        }
    }
</script>
