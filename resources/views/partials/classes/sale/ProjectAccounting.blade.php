@include('partials.classes.sale.SupportAccounting')
<script>

    class ProjectAccounting extends SupportAccounting {

		before(form) {
            this.no_set = [
                'effective_performance_of_contract', 'expected_effect'
            ];
            this.decimal = [
                'cptt_tax', 'after_commission_percent_request', 'month_percent_request',
                'month_percent_approved', 'after_commission_percent_approved', 'department_main_commission_sale_percent_request',
                'expected_effect_percent'
            ];
            this.contract_execution_costs = ['delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost',
                'money_transfer_cost', 'stock_interest_cost', 'other_cost'
            ];
            this.number = [...this.contract_execution_costs, 'extra_profit'];
            this.currentInputType = '';

            this.type2Operator = {
                1: '>',
                2: '>=',
                3: '',
                4: '<=',
                5: '<',
            }

			this.config = @json(App\Model\Common\Config::getConfig());
			this.tndn_tax = this.config.tndn;
			this.cptt_tax = this.config.tndn;
			this.products = form.products;
		}

		after(form) {
            this.market_development_percent = this.market_development_percent || 0;
            if (this.status === 0) {
                if(!this.department_request)
                    this.department_request = {}
            } else {
                if (!this.department_request) {
                    this.department_request = {}
                }
                if (!this.department_approved) {
                    this.department_approved = Object.assign({}, this.department_request)
                }
            }

            if (!this.expected_effect_percent) this.expected_effect_percent = 5;
            if(!this.parent?.id)
                this.delivery_cost = 0;
		}

        // Số tiền = % * Giá net công ty
		get expected_effect() {
			return Math.round(this.net_price.total * this.expected_effect_percent / 100);
		}

        get cost_price_after_vat() {
            return (this.cost_price || 0) + (this.vat_cost_price || 0);
        }

		get project_company_percent() {
			return 100 - this.project_department_percent;
		}

		get project_company_commission() {
			return Math.round(this.interest_after_tax * this.project_company_percent / 100);
		}

		get project_department_commission() {
			return Math.round(this.interest_after_tax * this.project_department_percent / 100);
		}

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return (this.interest_after_tax - (this._extra_profit || 0)) / this.net_price.total * 100;
        }

        get submit_data() {
            return {
                source_of_capital: this.source_of_capital,
                expected_effect_percent: this._expected_effect_percent || 0,
                expected_effect: this.expected_effect || 0,
                market_development_percent: this._market_development_percent || 0,
                market_development_cost: parseNumberString(this.market_development_cost),
                extra_profit: this._extra_profit || 0,
                commission_get_percent: this.commission_get_percent || 0,
                commission_get: this.commission_get || 0,
                total_commission_get: this.total_commission_get || 0,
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
                department_regulation: this.department_main_regulation,
                department_request: this.department_request,
                department_main: this.department_main_value,
                departments_support: this.departments_support
            }
        }
    }
</script>
