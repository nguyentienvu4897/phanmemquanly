@include('partials.classes.tech.InstallSummary')
<script>
    class InstallPaymentRequest extends BaseClass {

		before() {
			this.company_config = @json(App\Model\Common\Company::find(Auth::user()->info->company_id));
			this.no_set = ['sum_move_work_price', 'sum_incurred_work_price', 'sum_product_work_price', 'sum_work',
				'sum_work_price', 'total_payment', 'remain_payment'
			];
		}

		useSummary(summary) {
			this.install_summary_id = summary.id;
			this.install_summary = summary;
		}

		get install_summary() {
			return this._install_summary;
		}

		set install_summary(value) {
			this._install_summary = new InstallSummary(value, {mode: 'show'});
		}

		get work_price() {
			if (this.mode == 'show') return this._work_price;
			if (!this.company_config) return 0;
			return Number(this.company_config.work_price) || 0;
		}

		set work_price(value) {
			this._work_price = Number(value);
		}

		get sum_move_work_price() {
			if (!this.install_summary) return 0;
			return this.work_price * this.install_summary.sum_move_work;
		}

		get sum_incurred_work_price() {
			if (!this.install_summary) return 0;
			return this.work_price * this.install_summary.sum_incurred_work_qty;
		}

		get sum_product_work_price() {
			if (!this.install_summary) return 0;
			return this.work_price * this.install_summary.sum_product_work_norm;
		}

		get sum_work() {
			if (!this.install_summary) return 0;
			return this.install_summary.sum_move_work + this.install_summary.sum_incurred_work_qty + this.install_summary.sum_product_work_norm;
		}

		get sum_work_price() {
			return this.sum_move_work_price + this.sum_incurred_work_price + this.sum_product_work_price;
		}

		get total_payment() {
			if (!this.install_summary) return 0;
			return this.install_summary.sum_road_price +
				this.install_summary.sum_stay_price +
				this.install_summary.sum_other_cost_price +
				this.install_summary.sum_incurred_work_price +
				this.sum_work_price;
		}

		get remain_payment() {
			if (!this.install_summary) return 0;
			return this.total_payment - this.install_summary.sum_advances;
		}

        get submit_data() {
            return {
                install_summary_id: this.install_summary_id,
                note: this.note,
            }
        }
    }
</script>
