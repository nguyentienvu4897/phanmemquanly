@include('partials.classes.tech.InstallSummaryMemberDate')
<script>
    class InstallSummaryMember extends BaseChildClass {

        before(form) {
            this.all_employees = EMPLOYEES;
			this.decimal = ['work_coefficient'];
        }

        get dates() {
            return this._dates || [];
        }

        set dates(value) {
            let old = this.dates;
            this._dates = (value || []).map(val => new InstallSummaryMemberDate(val, this));
            this._dates.forEach(date => {
                let exist = old.find(val => val._day == date._day);
                if (exist) {
                    date.value = exist.value;
                }
            })
        }

        get work_days() {
            if (this.mode == 'show') return this._work_days;
            return this.dates.reduce((acc, cur) => {
                return acc + cur.work_day;
            }, 0)
        }

        set work_days(value) {
            this._work_days = Number(value);
        }

		get calculated_work_days() {
			return this.work_days * (this._work_coefficient || 0);
		}

		get contract_work() {
			if (!this.parent.sum_product_work_norm) return 0;
			return roundNumber(this.calculated_work_days / this.parent.sum_calculated_work_days * this.parent.sum_product_work_norm);
		}

        get submit_data() {
            return {
				employee_id: this.employee_id,
				work_coefficient: this._work_coefficient,
                dates: this.dates.map(val => val.submit_data),
                work_days: this.work_days
            }
        }
    }
</script>
