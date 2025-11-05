@include('partials.classes.sale.MonthlyCommissionAccountingRequestDetail')
<script>
    class MonthlyCommissionAccountingRequest extends BaseClass {
        before() {
            this.no_set = ['amount']
        }

        set details(value) {
            this._details = (value || []).map(val => new MonthlyCommissionAccountingRequestDetail(val, this));
        }

        get details() {
            return this._details;
        }

        get check_all() {
            const detailsChecked = (this.details || []).filter(val => val.checked);
            return detailsChecked.length === this.details.length;
        }

        set check_all(value) {
            this.details.forEach(val => {
                val.checked = !!value;
            });
        }

        get amount () {
            return this.details.filter(c => c.checked).reduce((acc, cur) => {
                return acc + Number(cur.monthly_commission_balance);
            }, 0)
        }

        get can_not_submit_data () {
            return this.details.some(d => d.checked && !d.can_request)
        }

        get submit_data() {
            return {
                note: this.note,
                request_ids: this.details.filter(d => d.checked).map(d => d.id)
            }
        }
    }
</script>
