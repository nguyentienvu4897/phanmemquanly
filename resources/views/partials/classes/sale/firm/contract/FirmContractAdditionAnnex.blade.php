@include('partials.classes.sale.firm.contract.FirmContract')
<script>
    class FirmContractAdditionAnnex extends FirmContract {
        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get parent_contract() {
            return this._parent_contract;
        }

        set parent_contract(value) {
            // this.combo_categories = [];
            this._parent_contract = value;
            if (value) {
                this.code = value.code + "-PL";
                this.price_type = value.price_type;
            }

            if (this._parent_contract && this._parent_contract.customer_type == 1) {
                this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getPersonalContractAdditionAnnexTemplates())->get());
            } else {
                this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getOrganizationContractAdditionAnnexTemplates())->get())
            }
            this._contract_type = '';
        }

        get total_before_adjustment() {
            if (this.mode === 'show') return this._total_before_adjustment;
            if (!this.parent_contract) return 0;
            return Number(this.parent_contract.final_total_after_vat);
        }

        set total_before_adjustment(value) {
            this._total_before_adjustment = Number(value);
        }

        get total_after_adjustment()
        {
            return Number(this.total_before_adjustment) + Number(this.total_after_vat)
        }

        get submit_data() {
            let data = {
                type: this.type,
                code: this.code,
                parent_contract_id: (this.parent_contract || {}).id,
                firm_quotation_id: this.firm_quotation_id,
                note: this.note,
                price_type: this.price_type,
                guarantee: this.guarantee,
                need_install: this.need_install,
                has_invoice: this.has_invoice,

                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_mobile: this.customer_mobile,
                customer_fax: this.customer_fax,
                customer_contact_name: this.customer_contact_name,
                contact_address: this.contact_address,
                customer_contact_phone: this.customer_contact_phone,

                customer_deputy_id: this.customer_deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,

                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_branch: this.bank_branch,
                bank_province_id: this.bank_province_id,

                identity_card_number: this.identity_card_number,
                identity_card_date: this._identity_card_date,
                identity_card_place: this.identity_card_place,

                company_account_id: this.company_account_id,
                signer_id: this.signer.id,
                signer_role_id: this.signer_role_id,

                contract_process_payments: this.payments.map(payment => payment.submit_data),
                template: this.template,
                template_print_product: this.template_print_product,

                department_main: this.department_main,
                departments_support: this.departments_support,

                groups: this.groups.map(val => val.submit_data) || [],
                tabs: this.tabs.map(val => val.submit_data) || [],
                costs: this.costs.map(val => val.submit_data) || [],
                revenue_costs: this.revenue_costs.map(val => val.submit_data) || [],

                total_product_discount: this.total_product_discount,
                delivery_extra: this._delivery_extra || 0,
                delivery_discount_percent: this.delivery_discount_percent || 0,
                delivery_discount: this.delivery_discount || 0,

                vat_extra_cost_percent: this.vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost || 0,

                total_market_costs_percent: this.total_market_costs_percent || 0,
                total_market_costs: this.total_market_costs || 0,
                market_costs: this.market_costs.filter(mc => mc._amount).map(val => val.submit_data),
                total_before_adjustment: this.total_before_adjustment || 0,

                combo_categories: this.combo_categories.map(val => val.submit_data),

            }
            data = jsonToFormData(data);
            return data;
        }
    }
</script>
