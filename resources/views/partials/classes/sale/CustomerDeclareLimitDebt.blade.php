@include('partials.classes.sale.DeclareLimitDebt')
<script>
    class CustomerDeclareLimitDebt extends BaseClass {

        before(form) {
        }

        after(form) {

        }

        set declare_limit_debt(value) {
            if (value.length == 0) {
                value = COMPANIES.reduce((acc, cur) => {
                    return [...acc, {company_id: cur.id, company_name: cur.name}];
                }, [])
            }
            this._declare_limit_debt = value.map(val => new DeclareLimitDebt(val, this))
        }

        get declare_limit_debt() {
            return this._declare_limit_debt;
        }

        get rowspan () {
            return this._declare_limit_debt.length + 1;
        }

        get submit_data() {
            return {
                customer_id: this.id,
                declare_limit_debt: this._declare_limit_debt.map(value => value.submit_data)
            }
        }
    }
</script>
