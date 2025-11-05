@include('partials.classes.sale.firm.contract.FirmContract')
@include('sale.firm.ztect_orders.partials.ZTInformationOrder')
@include('sale.firm.ztect_orders.partials.ZTArchListI')
@include('sale.firm.ztect_orders.partials.ZTArchListII')
<script>
    class ZTPrincipleOrder extends FirmContract {
        before(form) {
            super.before(form);
            this._medicals = [];
            this._roars = [];
        }

        after(form) {
            super.after(form);
        }

        get isPrincipleOrder()
        {
            return true;
        }

        get productIds()
        {
            return this.tab_products.map(p => p.product_id)
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        calculateProducts() {
            let groups = [];
            this.tabs.forEach(tab => {
                let exist = groups.find(val => val.vat_percent == tab.vat_percent);
                if (exist) exist.tabs.push(tab);
                else groups.push({
                    vat_percent: tab.vat_percent,
                    tabs: [tab],
                });
                let products = tab.products;
                products.forEach(p => p.vat_percent = tab.vat_percent)
            })
            this.groups = groups;
            this.active_group = 0;
        }

        onChangeRevenueCostVatPercent() {
            this.revenue_costs.forEach(c => c.vat_percent = this.revenue_cost_vat_percent)
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        set fake_gum_color_id (value) {
            this._fake_gum_color_id = Number(value);
        }

        get fake_gum_color_id () {
            return this._fake_gum_color_id || 0;
        }

        get medicals() {
            return this._medicals || [];
        }

        set medicals(value) {
            this._medicals = [...new Set(value)];
        }

        get roars() {
            return this._roars || [];
        }

        set roars(value) {
            this._roars = [...new Set(value)];
        }

        get documents() {
            return (this.job_application_file || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get archListI() {
            return this._archListI || [];
        }

        set archListI(value) {
            this._archListI = (value || []).map(val => new ZTArchListI(val, this))
        }

        get archListII() {
            return this._archListII || [];
        }

        set archListII(value) {
            this._archListII = (value || []).map(val => new ZTArchListII(val, this))
        }

        get is_patient() {
            return this._is_patient;
        }

        set is_patient(value) {
            this._is_patient = !!value;
        }

        get submit_data() {
            this.calculateProducts();
            let data = {
                code: this.code,
                parent_contract_id: (this.parent_contract || {}).id,
                note: this.note,
                has_invoice: this.has_invoice,
                is_patient: this.is_patient ? 1 : 0,
                patient_name: this.patient_name,
                patient_gender: this.patient_gender,
                patient_mobile: this.patient_mobile,
                patient_address: this.patient_address,
                patient_birthday: this.patient_birthday,
                patient_order_date: this.patient_order_date,
                patient_delivery_date: this.patient_delivery_date,
                medicals: this.medicals || [],
                patient_note: this.patient_note,
                tooth_color_id: this.tooth_color_id,
                color_guide: this.color_guide,
                tooth_pulp_color_id: this.tooth_pulp_color_id,
                fake_gum_color_id: this.fake_gum_color_id,
                roars: this.roars || [],
                desired_dental: this.desired_dental,
                color_id: this.color_id,
                open_biting: this.open_biting,
                delivery_cost: this._delivery_cost || 0,
                delivery_vat_percent: this.delivery_vat_percent,
                delivery_vat: this.delivery_vat || 0,
                delivery_after_vat: this.delivery_after_vat || 0,

                total_market_costs_percent: this.total_market_costs_percent || 0,
                total_market_costs: this.total_market_costs || 0,
                market_costs: this.market_costs.filter(mc => mc._amount).map(val => val.submit_data),
                department_main: this.department_main,
                departments_support: this.departments_support,
                tabs: this.tabs.map(val => val.submit_data),
                groups: this.groups.map(val => val.submit_data).filter(g => g.products.length),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),

                combo_categories: this.combo_categories.map(val => val.submit_data),
                firm_contract_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                })),
                archListI: this.archListI.map(val => val.submit_data),
                archListII: this.archListII.map(val => val.submit_data),
            }
            data.department_main = JSON.stringify(data.department_main);
            data.tabs = JSON.stringify(data.tabs);
            data.groups = JSON.stringify(data.groups);

            data = jsonToFormData(data);
            return data;
        }
    }
</script>
