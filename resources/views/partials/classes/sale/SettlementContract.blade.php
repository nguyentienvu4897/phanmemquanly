<script>
    class SettlementContract extends BaseClassWithFile {
        before() {
            this.set_on_contract = [
                'contract_code',
                'customer_id', 'customer_name', 'customer_address', 'customer_code',
                'customer_mobile', 'customer_contact_name', 'contact_address',
                'customer_contact_phone', 'customer_short_name', 'identity_card_number',
                'employee_name', 'department_name',
                'actual_revenue', 'actual_amount',
                'amount_calculate_interest', 'number_days_calculate_interest', 'interest_rate', 'amount_interest',
                'handover_date', 'latest_payment_date', 'days_overdue', 'support_accounting', 'settlement_info',
                'days_calculate_interest', 'export_info', 'status', 'accounting', 'customer', 'receive_percent',
                'employee_create', 'note', 'attachments', 'annex_info', 'diff_info', 'settlement_tabs'
            ];
            this.number = ['amount_calculate_interest', 'number_days_calculate_interest', 'amount_interest', 'tndn_extra'];
            this.decimal = ['interest_rate'];

        }

        get contractable() {
            return this._contractable;
        }

        set contractable(value) {
            this._contractable = value || {};
            this.set_on_contract.forEach((key) => {
                this[key] = value[key];
            })
        }

        get isFirmContract()
        {
            if (!this.contractable_type) return false;
            return this.contractable_type.includes('FirmContract')
        }

        get isWrServiceContract()
        {
            if (!this.contractable_type) return false;
            return this.contractable_type.includes('WrServiceContract')
        }

        updateAmountInterest = function () {
            this.amount_interest = this.days_calculate_interest.reduce((acc, cur) => {
                return acc + (cur.diff_days * cur.debt_amount * (this._interest_rate / 365 / 100));
            }, 0)
        }

        get submit_data() {
            let data =  {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contract_code: this.contractable?.code || this.contract_code,
                product_export_request_id: this.product_export_request_id,
                product_export_request_code: this.product_export_request_code,
                borrow_sell_request_id: this.borrow_sell_request_id,
                borrow_sell_request_code: this.borrow_sell_request_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                identity_card_number: this.identity_card_number,
                customer_address: this.customer_address,
                customer_mobile: this.customer_mobile,
                note: this.note
            }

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
