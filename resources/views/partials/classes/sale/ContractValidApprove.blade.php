<script>
    class ContractValidApproveProduct {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get net_price() {
            if (!this.price || !this.quantity) return 0;
            return this.quantity * this.adjusted_price * (100 - this.sale_max_percent) / 100;
        }

        get sell_price() {
            if (!this.price || !this.quantity) return 0;
            return this.quantity * this.adjusted_price;
        }
    }

    class ContractValidApprove {
        constructor(obj, mode = "edit", scope = null) {
			this.no_set = ['valid_date', 'month_department_amount', 'month_department_lead_amount',
				'month_part_lead_amount', 'month_employee_percent ', 'month_employee_amount',
				'products', 'total_price', 'sale_quota'
			];
            this.scope = scope;
            this.mode = mode;
            this.products = obj.products;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
            this._valid_date = obj.valid_date;
            this._difference_tax_percent = obj.difference_tax_percent || 0;
            this._market_development_percent = obj.market_development_percent || 0;
        }

        get net_price() {
            if (this.mode == 'show') return this._net_price;
            return this.products.reduce((acc, cur) => {
                return acc + cur.net_price;
            }, 0)
        }

        set net_price(value) {
            this._net_price = Number(value);
        }

        get total_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.sell_price;
            }, 0)
        }

        get sale_quota() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.sell_price - cur.net_price);
            }, 0)
        }

        get sale_quota_percent() {
            return roundNumber(this.sale_quota / this.total_price * 100, 2);
        }

        get sale_invoice() {
            return this._sale_invoice;
        }

        set sale_invoice(value) {
            value = Number(value);
            this._sale_invoice = value;
        }

        get total_sale() {
            return Number(this.sale_cost || 0) + Number(this.sale_invoice);
        }

        get sale_invoice_percent() {
            return roundNumber(this._sale_invoice / this.total_price * 100, 2);
        }

        get customer_cost() {
            return Number(this.total_extra_cost) + Number(this.commission_cost) - Number(this.vat_extra_cost);
        }

        get total_extra_cost_percent() {
            return roundNumber(Number(this.total_extra_cost) / this.total_price * 100, 2)
        }

        get sale_fund_remain() {
            return this.sale_quota - this.sale_invoice - this.commission_cost;
        }

        get sale_fund_remain_percent() {
            return roundNumber(this.sale_fund_remain / this.net_price * 100, 2);
        }

        get difference_tax_percent() {
            if (this.sale_quota < this.sale_invoice) return 0;
            return this._difference_tax_percent;
        }

        set difference_tax_percent(value) {
            value = Number(value);
            this._difference_tax_percent = value;
        }

        get difference_tax_amount() {
            return this._difference_tax_percent * (this.sale_quota - this.sale_invoice) / 100;
        }

        get market_development_percent() {
            @if (Auth::user()->isRole('Giám đốc'))
            return this._market_development_percent;
            @else
            return 0;
            @endIf
        }

        set market_development_percent(value) {
            value = Number(value);
            this._market_development_percent = value;
        }

        get market_development_cost() {
            if (this.mode == 'show') return this._market_development_cost;
            return (this._market_development_percent || 0) * this.cost_before_vat / 100;
        }
        set market_development_cost(value) {
            this._market_development_cost = Number(value);
        }

        get employee_get() {
            if (this.sale_fund_remain < 0) return 0;
            return this.sale_fund_remain - this.difference_tax_amount;
        }

        get cost_before_vat() {
            return this._cost_before_vat;
        }

        set cost_before_vat(value) {
            value = Number(value);
            this._cost_before_vat = value;
        }

        get gain_from_contract() {
            return this._cost_before_vat - this.market_development_cost - this.customer_cost;
        }

        get risk_fund() {
            return this._risk_fund;
        }

        set risk_fund(value) {
            value = Number(value);
            this._risk_fund = value;
        }

        get risk_fund_amount() {
            return this.gain_from_contract * this._risk_fund / 100;
        }

        get month_department_percent() {
            return this._month_department_percent;
        }

        set month_department_percent(value) {
            value = Number(value);
            this._month_department_percent = value;
        }

        get month_department_amount() {
            return this._month_department_percent * this.gain_from_contract / 100;
        }

        get month_department_lead_percent() {
            return this._month_department_lead_percent;
        }

        set month_department_lead_percent(value) {
            value = Number(value);
            this._month_department_lead_percent = value;
        }

        get month_department_lead_amount() {
            return this.month_department_amount * this._month_department_lead_percent / 100;
        }

        get month_part_lead_percent() {
            return this._month_part_lead_percent;
        }

        set month_part_lead_percent(value) {
            value = Number(value);
            this._month_part_lead_percent = value;
        }

        get month_part_lead_amount() {
            return this.month_department_amount * this._month_part_lead_percent / 100;
        }

        get month_employee_percent() {
            return 100 - this._month_department_lead_percent - this._month_part_lead_percent;
        }

        get month_employee_amount() {
            return this.month_department_amount * this.month_employee_percent / 100;
        }

        get temp_profit() {
            return this.gain_from_contract - Number(this.company_cost_price) - this.risk_fund_amount - this.month_department_amount;
        }

        get contract_effect() {
            return this.temp_profit / this.cost_before_vat * 100;
        }

        get products() {
            return this._products;
        }

        set products(value) {
            this._products = (value || []).map(val => new ContractValidApproveProduct(val));
        }

        get valid_date() {
            if (!this._valid_date) return '';
            return moment(this._valid_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set valid_date(value) {
            if (!value) return this._valid_date = null;
            this._valid_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get documents() {
            return (this.valid_approve_document || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                valid_date: this._valid_date,
                market_development_percent: this._market_development_percent,
                difference_tax_percent: this._difference_tax_percent,
                risk_fund: this._risk_fund,
                month_department_percent: this._month_department_percent,
                valid_comment: this.valid_comment,
            }
        }
    }
</script>
