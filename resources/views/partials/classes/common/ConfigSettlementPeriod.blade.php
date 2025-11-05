@include('partials.classes.common.ConfigSettlementPeriodDetail')
<script>
    class ConfigSettlementPeriod extends BaseClass{
        before(form) {
            this._details = [];
        }

        after(form) {
            if (this.details.length == 0) {
                this._details.push(new ConfigSettlementPeriodDetail({}, this));
            }
        }

        set details(value){
            this._details = (value || []).map(val => new ConfigSettlementPeriodDetail(val, this));
        }

        get details(){
            return this._details || [];
        }

        addDetail() {
            this._details.push(new ConfigSettlementPeriodDetail({}, this))
        }

        removeDetail (index) {
            this._details.splice(index, 1);
        }

        get submit_data() {
            return {
                year: this.year,
                details: this._details.map((val, index) => {
                    return {...val.submit_data, period: index + 1}
                })
            }
        }
    }
</script>
