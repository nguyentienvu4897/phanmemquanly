@include('partials.classes.sale.ProjectAnalysisTab')
@include('partials.classes.sale.ProjectAnalysisCost')
@include('partials.classes.sale.SupportAccounting')
@include('partials.classes.sale.ProjectAccounting2')
<script>
    class ProjectAnalysis extends BaseClass {

        before(form) {
            this.no_set = ['total_vat_cost', 'amount_after_vat'];
            this.active_tab = null;
        }

        after(form) { }

        useQuotation(quotation) {
            this.project_quotation = quotation;
			this.accounting = quotation;
            this.active_tab = null;
            this.code = quotation.code;
            this.customer_name = quotation.customer_name;
            if (quotation) {
                this.tabs = quotation.tabs;
                this.costs = quotation.costs;
                this.revenue_costs = quotation.revenue_costs;
            }
        }

		get accounting() {
            return this._accounting || {};
        }

        set accounting(value) {
            if (this.project_quotation.quotation_type == 5) {
                this._accounting = new ProjectAccounting2(value || {}, this);
            } else {
                this._accounting = new SupportAccounting(value || {}, this);
            }
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new ProjectAnalysisTab(val, this))
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ProjectAnalysisCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs || [];
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ProjectAnalysisCost(val, this));
        }

        get product_discount_percent()
        {
            if (this.project_quotation)
                return Number(this.project_quotation.sale_invoice) / (Number(this.project_quotation.total_cost) + Number(this.project_quotation.total_extra_cost)) * 100;
            return 0
        }

        /**
         * Dịch vụ đi kèm
         */
        get total_revenue_cost() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + parseFloat(cur.price);
            }, 0)
        }

        get total_revenue_cost_extra() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_revenue_cost_discount() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount);
            }, 0)
        }

        get total_revenue_cost_after_discount() {
            return this.total_revenue_cost + this.total_revenue_cost_extra - this.total_revenue_cost_discount
        }

        get total_revenue_cost_vat() {
            return this.revenue_costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_revenue_cost_after_vat() {
            return this.total_revenue_cost_after_discount + this.total_revenue_cost_vat
        }

        /**
         * Chi phí
         */
        get total_other_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + parseFloat(cur.price);
            }, 0)
        }

        get total_other_cost_extra() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_extra || 0);
            }, 0)
        }

        get total_other_cost_discount() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.value_discount);
            }, 0)
        }

        get total_other_cost_after_discount() {
            return this.total_other_cost + this.total_other_cost_extra - this.total_other_cost_discount
        }

        get total_other_cost_vat() {
            return this.costs.reduce((acc, cur) => {
                return acc + Number(cur.vat_cost);
            }, 0)
        }

        get total_other_cost_after_vat() {
            return this.total_other_cost_after_discount + this.total_other_cost_vat
        }

        get total_vat_cost() {
            return Number(this.project_quotation?.vat_cost) + this.total_revenue_cost_vat + this.total_other_cost_vat + Number(this.project_quotation?.delivery_vat_cost);
        }

        get amount_after_vat() {
            return Number(this.project_quotation?.total_cost_all_after_discount) + this.total_vat_cost;
        }

        // thanh toán trước
        get pre_payment() {
            return this._pre_payment || 0;
        }

        set pre_payment(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > 100) value = 100;
            this._pre_payment = value;
        }

        get submit_data() {
            if (!this.project_quotation) return;
            const accounting_data = this.accounting.submit_data;
            const tabs = this.tabs.map(tab => {
                return {tab_id: tab.id, supplier_name: tab.supplier_name}
            })
            return {
                project_quotation_id: this.project_quotation.id,
                quotation_type: this.project_quotation.quotation_type,
                pre_payment: this.pre_payment,
                supplier_name: this.supplier_name,
                tabs: tabs,
                ...accounting_data,
                valid_approver_id: this.approver?.id
            }
        }
    }
</script>
