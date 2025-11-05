<script>
    class ContractTermAnnex extends BaseClassWithFile {

		before(form) {
			this.provinces = @json(\App\Model\Common\Province::getForSelect());
            this.no_set = [];
        }

		get code() {
			return this._code;
		}

		set code(value) {
			this._code = (value || '').toUpperCase();
		}

		chooseContract(contract) {
			this.contract = contract;
			this.code = contract.code + "-PL";
			this.template = contract.template;
		}

		chooseApprover(approver) {
			this.approver = approver;
			this.approver_role_id = approver.roles[0].id;
		}

        get submit_data() {
            let data = {
				code: this.code,
				contract_id: (this.contract || {}).id,
				template: this.template,
				approver_id: (this.approver || {}).id,
				approver_role_id: this.approver_role_id,
				delete_attachments: this.delete_attachments
            };

			data = jsonToFormData(data);

            if (this.addition_attachments) {
                this.addition_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                })
            }

            return data;
        }
    }
</script>
