<script>
    class ContractValidApproveRequest extends BaseClassWithFile {

		before(form) {
			this.no_set = ['valid_date'];
			this.number = ['ground_design_time_amount', 'construction_supervision_time_amount'];
			this.boolean = ['need_install'];
			this.config = @json(App\Model\Common\Config::getConfig());
		}

		after(form) {
			this._valid_date = form.valid_date;
		}

        get valid_date() {
            return dateGetter(this._valid_date);
        }

        set valid_date(value) {
            this._valid_date = dateSetter(value);
        }

		addContact() {
			if (!this.contacts) this.contacts = [];
			this.contacts.push({});
		}

		removeContact(index) {
			this.contacts.splice(index, 1);
		}

		get submit_data() {
			let data = {
				valid_date: this._valid_date,
				need_install: this.need_install,
				expect_install_date: this.expect_install_date,
				valid_note: this.valid_note,
				ground_design_time_amount: this._ground_design_time_amount,
				ground_design_date: this.ground_design_date,
				construction_supervision_time_amount: this._construction_supervision_time_amount,
				construction_supervision_date: this.construction_supervision_date,
				contacts: this.contacts,
                approver_id: this.approver?.id,
                approver_role_id: this.approver_role_id
			}

			return jsonToFormData(data);
		}
    }
</script>
