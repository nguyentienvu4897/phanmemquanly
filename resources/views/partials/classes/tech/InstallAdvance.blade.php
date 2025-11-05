@include('partials.classes.tech.InstallSummary')
<script>
    class InstallAdvance extends BaseClass {

		before() {
			this.decimal = ['money'];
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

        get submit_data() {
            return {
                install_summary_id: this.install_summary_id,
                note: this.note,
				money: this._money,
				deadline: this.deadline
            }
        }
    }
</script>
