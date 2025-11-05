<script>

    class ServiceContractValidApprove extends BaseClass {
        before() {
            this.decimal = ['cptt_tax', 'tndn_tax', 'commission_get_percent'];
            this.contract_execution_costs = ['delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost', 'money_transfer_cost',
                'stock_interest_cost', 'other_cost'];
            this.number = [...this.contract_execution_costs];
            this.currentInputType = '';
        }

        after() {
            this.market_development_percent = 0;
        }

        setInputType(type) {
            this.currentInputType = type;
        }

        get valid_date() {
            if (!this._valid_date) return '';
            return moment(this._valid_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set valid_date(value) {
            if (!value) return this._valid_date = null;
            this._valid_date = moment(value, "YYYY-MM-DD");
        }

        get documents() {
            return (this.valid_approve_document || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get market_development_percent() {
            return this._market_development_percent || 0;
        }

        set market_development_percent(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._market_development_percent = value;
        }

        // get enable_tndn() {
        //     return this._vat_cost_percent > 0 || this._vat_percent > 0;
        // }

        get market_development_cost() {
            if (this.currentInputType === 'market_development_cost' || this.mode === 'show') {
                return (this._market_development_cost || 0).toLocaleString('en');
            } else {
                return Math.round((this._market_development_percent || 0) * this.cost_for_market_development / 100).toLocaleString('en');
            }
        }

        set market_development_cost(value) {
            let market_development_cost = parseNumberString(value);
            if (market_development_cost < 0) market_development_cost = 0;
            if (market_development_cost > this.cost_for_market_development) market_development_cost = this.cost_for_market_development;
            this._market_development_cost = market_development_cost;
            if (this.mode !== 'show') {
                if (this.cost_for_market_development) this._market_development_percent = market_development_cost / this.cost_for_market_development * 100;
            }
        }

        get market_development_tax() {
            if (this.mode === 'show') return this._market_development_tax;
            return Math.round(parseNumberString(this.market_development_cost) * this.cptt_tax / 100);
        }

        set market_development_tax(value) {
            this._market_development_tax = Number(value);
        }

        // Chi phí KD được hưởng
        get employee_get_before_tndn() {
            return this.before_vat.total - this.net_price.total - this.commission_cost - this.extra.total - parseNumberString(this.market_development_cost);
        }

        get tndn() {
            if (this.mode === 'show') return this._tndn;
            if (this.employee_get_before_tndn < 0) return 0;
            return Math.round(this.employee_get_before_tndn * this.tndn_tax / 100);
        }

        set tndn(value) {
            this._tndn = Number(value);
        }

        // Chênh lệch còn lại KD được hưởng
        get employee_get() {
            return this.employee_get_before_tndn - this.tndn;
        }

        get gain_from_contract() {
            let value = this.before_vat.total - this.customer_cost - parseNumberString(this.market_development_cost);
            if (this.employee_get >= 0) {
                value -= this.employee_get;
            }
            return value;
        }

        // Doanh số tính thưởng năng suất
        get sale_commission() {
            let value = this.net_price.product + this.net_price.service_pack + this.net_price.repair_service;
            if (this.employee_get >= 0) {
                return value;
            }
            else {
                return value + this.employee_get;
            }
        }

        get commission_get() {
            return Math.round(this.sale_commission * (this.commission_get_percent || 0) / 100);
        }

        get diff() {
            return this.employee_get > 0 ? this.employee_get : 0;
        }

        get diff_employee_percent() {
            return 100 - this.diff_department_lead_percent - this.diff_part_lead_percent;
        }

        get diff_employee_amount() {
            return Math.round(this.diff * this.diff_employee_percent / 100);
        }

        get diff_department_lead_amount() {
            return Math.round(this.diff * this.diff_department_lead_percent / 100);
        }

        get diff_part_lead_amount() {
            return Math.round(this.diff * this.diff_part_lead_percent / 100);
        }

        get commission_employee_percent() {
            return 100 - this.commission_department_lead_percent - this.commission_part_lead_percent;
        }

        get commission_employee_amount() {
            return Math.round(this.commission_get * this.commission_employee_percent / 100);
        }

        get commission_department_lead_amount() {
            return Math.round(this.commission_get * this.commission_department_lead_percent / 100);
        }

        get commission_part_lead_amount() {
            return Math.round(this.commission_get * this.commission_part_lead_percent / 100);
        }

        get risk_fund_amount() {
            return Math.round(this.risk_fund * this.sale_commission / 100);
        }

        get total_contract_execution_costs() {
            let total = 0;
            this.contract_execution_costs.forEach(key => {
                total += parseNumberString(this[key]);
            })
            return total;
        }

        // Lợi nhuận gộp XĐKQKD
        get gross_profit() {
            return this.gain_from_contract - this.capital_cost - this.total_contract_execution_costs - this.commission_get - this.vat_extra_cost - this.tndn;
        }

        // Lợi nhuận gộp tính thuế
        get gross_profit_tax() {
            return this.after_discount.total - this.capital_cost - this.total_contract_execution_costs;
        }

        // Thuế TNCN tạm tính (hợp đồng)
        get contract_tndn() {
            return Math.round(this.gross_profit_tax * this.tndn_tax / 100 - this.vat_extra_cost);
        }

        // Lãi sau thuế XĐKQKD
        get interest_after_tax() {
            return this.gross_profit - this.contract_tndn - this.commission_get;
        }

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return this.interest_after_tax / this.net_price.total * 100;
        }

        get submit_data() {
            return {
                market_development_percent: this._market_development_percent,
                market_development_cost: parseNumberString(this.market_development_cost),
                commission_get_percent: this.commission_get_percent,
                tndn_tax: this.tndn_tax,
                cptt_tax: this.cptt_tax,
                total_contract_execution_costs: this.total_contract_execution_costs,
                contract_execution_costs: {
                    delivery_cost: this._delivery_cost,
                    loading_cost: this._loading_cost,
                    install_cost: this._install_cost,
                    transfer_cost: this._transfer_cost,
                    money_transfer_cost: this._money_transfer_cost,
                    stock_interest_cost: this.stock_interest_cost,
                    other_cost: this.other_cost
                },
                valid_comment: this.valid_comment,
            }
        }
    }
</script>
