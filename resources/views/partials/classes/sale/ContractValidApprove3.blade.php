<script>
    class ContractValidApprove3 extends BaseClassWithFile {

		before(form) {
			this.no_set = ['valid_date', 'month_department_amount', 'month_department_lead_amount',
				'month_part_lead_amount', 'month_employee_percent ', 'month_employee_amount', 'total_price',
				'sale_quota', 'employee_get_before_tndn', 'sale_commission', 'net_price', 'total_discount',
				'revenue_calculate', 'commission_get', 'market_development_cost', 'commission_cost_reduce',
				'customer_extra_cost', 'diff_department_lead_amount', 'risk_fund_amount',
            	'diff_part_lead_amount', 'commission_department_lead_amount', 'commission_part_lead_amount',
				'diff_employee_percent', 'diff_employee_amount', 'commission_employee_percent', 'commission_employee_amount',
				'cost_after_extra', 'total_after_discount'
        	];
			this.number = [
				'vat_cost_percent', 'vat_percent', 'sale_invoice', 'product_net_price', 'total_cost',
				'sum_revenue_cost_before_discount', 'sum_revenue_cost_discount', 'sum_revenue_cost_after_discount',
                'sum_cost_before_discount', 'sum_cost_discount', 'sum_cost_after_discount',
                'sum_revenue_cost_discount_rate', 'revenue_cost_net_price',
                'delivery_cost_before_discount', 'delivery_cost_discount', 'sum_cost_discount_rate', 'cost_net_price',
				'cost_after_sale', 'delivery_cost',
				'commission_cost_percent', 'total_extra_cost', 'vat_extra_cost', 'commission_cost',
				'cost_before_vat'
			];
			this.boolean = ['need_install'];
			this.config = @json(App\Model\Common\Config::getConfig());
			this.tndn_tax = this.config.tndn;
			this.cptt_tax = this.config.tndn;
			this.revenue_calculate_percent = 100;
		}

		after(form) {
            this._market_development_percent = form.market_development_percent || 0;
			this.market_development_cost = form.market_development_cost || 0;
			this._valid_date = form.valid_date;
		}

		get price_name() {
			if (this.price_type == 1 || (this.contract && this.contract.price_type == 1)) return "Bán lẻ";
			return "Bán buôn";
		}

		get total_price() {
            return (this._total_cost || 0) + (this._sum_revenue_cost_before_discount || 0) + (this._sum_cost_before_discount || 0) + (this._delivery_cost_before_discount || 0);
        }

		get total_discount() {
			return (this._sale_invoice || 0) + this._sum_revenue_cost_discount + this._sum_cost_discount + (this._delivery_cost_discount || 0);
		}

		get total_after_discount() {
			return (this._cost_after_sale || 0) + (this._sum_revenue_cost_after_discount || 0)+ (this._sum_cost_after_discount || 0) + (this._delivery_cost || 0);
		}

		get product_sale_quota() {
			return (this._total_cost || 0) - (this._product_net_price || 0);
		}

		get cost_sale_quota() {
			return (this._sum_cost_after_discount || 0) - (this._cost_net_price || 0);
		}

        get sale_quota() {
            return this.product_sale_quota + this._sum_revenue_cost_discount_rate + this._sum_cost_discount_rate + (this._delivery_cost || 0);
        }

		get net_price() {
            return (this._product_net_price || 0) + (this._revenue_cost_net_price || 0) + (this._cost_net_price || 0);
        }

		get commission_cost_reduce() {
            return Math.round((this._total_extra_cost || 0) * (this._commission_cost_percent || 0) / 100);
        }

		get take_from_extra() {
			return (this._vat_extra_cost || 0) + this.commission_cost_reduce;
		}

		get customer_extra_cost() {
            return (this._total_extra_cost || 0) - this.commission_cost_reduce - (this._vat_extra_cost || 0);
        }

        get customer_cost() {
            return this.customer_extra_cost + (this._commission_cost || 0);
        }

		get cost_for_market_development() {
			return (this._cost_before_vat || 0) - (this._delivery_cost || 0);
		}

        get market_development_percent() {
            return this._market_development_percent;
        }

        set market_development_percent(value) {
            value = Number(value);
			if (value < 0) value = 0;
            this._market_development_percent = value;
        }

		get market_development_cost() {
            return Math.round((this._market_development_percent || 0) * this.cost_for_market_development / 100).toLocaleString('en');
        }

        set market_development_cost(value) {
            let market_development_cost = parseNumberString(value);
			if (market_development_cost < 0) market_development_cost = 0;
            if (market_development_cost > this.cost_for_market_development) market_development_cost = this.cost_for_market_development;
            if (this.cost_for_market_development) this._market_development_percent = market_development_cost / this.cost_for_market_development * 100;
        }

        get _market_development_cost() {
            return Math.round((this._market_development_percent || 0) * this.cost_for_market_development / 100);
        }

		get enable_tndn() {
			return this._vat_cost_percent > 0 || this._vat_percent > 0;
		}

		get tndn_tax() {
			if (!this.enable_tndn) return 0;
			return this._tndn_tax || 0;
		}

		set tndn_tax(value) {
			this._tndn_tax = Number(value);
		}

		get cptt_tax() {
			return this._cptt_tax || 0;
		}

		set cptt_tax(value) {
			this._cptt_tax = Number(value);
		}

		get market_development_tax() {
			if (this.mode == 'show') return this._market_development_tax;
            return Math.round(this._market_development_cost * this.cptt_tax / 100);
        }

		set market_development_tax(value) {
			this._market_development_tax = Number(value);
		}

		// Chi phí KD được hưởng
		get employee_get_before_tndn() {
            return (this._cost_before_vat || 0) - this.net_price - (this._commission_cost || 0) - (this._total_extra_cost || 0) - this._market_development_cost;
        }

		get tndn() {
			if (this.mode == 'show') return this._tndn;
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

		get cost_after_extra() {
            return this._cost_after_extra;
        }

        set cost_after_extra(value) {
            this._cost_after_extra = Number(value);
        }

        get gain_from_contract() {
            if (this.employee_get >= 0) return this._cost_before_vat - this._market_development_cost - this.customer_cost - this.employee_get;
			else return this._cost_before_vat - this._market_development_cost - this.customer_cost;
		}

		// Doanh số tính thưởng năng suất
		get sale_commission() {
			if (this.employee_get >= 0) return this.net_price;
			else return this.net_price + this.employee_get;
		}

		// Tỉ lệ được tính doanh thu
		get revenue_calculate_percent() {
			return this._revenue_calculate_percent || 0;
		}

		set revenue_calculate_percent(value) {
			this._revenue_calculate_percent = Number(value);
		}

		get revenue_calculate() {
			return Math.round(this.sale_commission * this.revenue_calculate_percent / 100);
		}

		// Thưởng năng suất
		get commission_get_percent() {
			return this._commission_get_percent;
		}

		set commission_get_percent(value) {
			this._commission_get_percent = Number(value);
		}

		get commission_get() {
			return Math.round(this.sale_commission * (this.commission_get_percent || 0) / 100);
		}

        get valid_date() {
            return dateGetter(this._valid_date);
        }

        set valid_date(value) {
            this._valid_date = dateSetter(value);
        }

		get diff() {
			return this.employee_get > 0 ? this.employee_get : 0;
		}

        get diff_department_lead_percent() {
            return this._diff_department_lead_percent;
        }

        set diff_department_lead_percent(value) {
            value = Number(value);
            this._diff_department_lead_percent = value;
        }

        get diff_department_lead_amount() {
            return Math.round(this.diff * this._diff_department_lead_percent / 100);
        }

        get diff_part_lead_percent() {
            return this._diff_part_lead_percent;
        }

        set diff_part_lead_percent(value) {
            value = Number(value);
            this._diff_part_lead_percent = value;
        }

        get diff_part_lead_amount() {
            return Math.round(this.diff * this._diff_part_lead_percent / 100);
        }

        get diff_employee_percent() {
            return 100 - this._diff_department_lead_percent - this._diff_part_lead_percent;
        }

        get diff_employee_amount() {
            return Math.round(this.diff * this.diff_employee_percent / 100);
        }


		get commission_department_lead_percent() {
            return this._commission_department_lead_percent;
        }

        set commission_department_lead_percent(value) {
            value = Number(value);
            this._commission_department_lead_percent = value;
        }

        get commission_department_lead_amount() {
            return Math.round(this.commission_get * this._commission_department_lead_percent / 100);
        }

        get commission_part_lead_percent() {
            return this._commission_part_lead_percent;
        }

        set commission_part_lead_percent(value) {
            value = Number(value);
            this._commission_part_lead_percent = value;
        }

        get commission_part_lead_amount() {
            return Math.round(this.commission_get * this._commission_part_lead_percent / 100);
        }

        get commission_employee_percent() {
            return 100 - this._commission_department_lead_percent - this._commission_part_lead_percent;
        }

        get commission_employee_amount() {
            return Math.round(this.commission_get * this.commission_employee_percent / 100);
        }

		get risk_fund() {
            return this._risk_fund;
        }

        set risk_fund(value) {
            value = Number(value);
            this._risk_fund = value;
        }

		get risk_fund_amount() {
			return Math.round(this.risk_fund * this.sale_commission / 100);
		}

        get gross_profit() {
            return Math.round(this.gain_from_contract - this.company_cost_price - this.commission_get - this._vat_extra_cost  - this.tndn);
        }

        get submit_data() {
            return {
                valid_date: this._valid_date,
                market_development_percent: this._market_development_percent,
				market_development_cost: this._market_development_cost,
				revenue_calculate_percent: this.revenue_calculate_percent,
                commission_get_percent: this.commission_get_percent,
                valid_comment: this.valid_comment,
				cptt_tax: this.cptt_tax,
				tndn_tax: this.tndn_tax
            }
        }
    }
</script>
