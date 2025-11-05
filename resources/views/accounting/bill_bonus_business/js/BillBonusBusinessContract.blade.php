<script>
    class BillBonusBusinessContract {
        constructor(form, parent) {
			this.no_set = ['month_bonus_number', 'quarterly_bonus_percent', 'quarterly_bonus_number', 'total_bonus'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set employee_id(value) {
            this._employee_id = value;
        }

        get employee_id() {
            return this._employee_id;
        }

        set after_commission_percent(value) {
            this._after_commission_percent = value ? value : 0;
        }

        get after_commission_percent() {
            return this._after_commission_percent;
        }

        set settlement_number(value) {
            this._settlement_number = value ? value : 0;
        }


        get settlement_number() {
            return this._settlement_number ? roundNumber(this._settlement_number).toLocaleString('en') : '';
        }

        get month_bonus_number() {
            let self = this;
            let number = 0;
            if (self.parent.month_percent) {
                number = Math.round(this._settlement_number * (self.parent.month_percent/100));
                return roundNumber(number).toLocaleString('en');
            }
            return number;
        }

        get quarterly_bonus_percent() {
            let self = this;
            let number = 0;
            if (self.parent.quarterly_percent) {
                number = self.parent.quarterly_percent;
                return number;
            }
            return number;
        }

        get quarterly_bonus_number() {
            let number = 0;
            if (this.quarterly_bonus_percent) {
                number =  Math.round(this._settlement_number * (this.quarterly_bonus_percent/100));
                return roundNumber(number).toLocaleString('en');
            }
            return number;
        }

        get total_bonus() {
            let number = roundNumber(this.month_bonus_number) + roundNumber(this.quarterly_bonus_number);
            if (number) {
                return roundNumber(number).toLocaleString('en');
            }
            return 0;
        }

        getContractLink = (contract) => {
            let link = '';
            if (contract.contract_type == 'wr') {
                link = "/admin/customer-care/warranty_repair_contracts/" + contract.contract_id + "/show";
            } else if (contract.contract_type == 'firm') {
                link = "/admin/sale/firm-contracts/" + contract.contract_id;
            }
            return `<a href="${link}" title="Xem" target="_blank" >${contract.contract_code}</a>`;
        }


        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_name: this.employee_name,
                employee_code: this.employee_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                contract_id: this.contract_id,
                contract_code: this.contract_code,
                settlement_number: this._settlement_number,
                contract_type: this.contract_type,
                after_commission_percent: this.after_commission_percent,
                month_bonus_number: roundNumber(this.month_bonus_number),
                quarterly_bonus_percent: this.quarterly_bonus_percent,
                quarterly_bonus_number: roundNumber(this.quarterly_bonus_number),
                total_bonus: roundNumber(this.total_bonus),
            }
        }

    }
</script>
