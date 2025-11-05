<script>
    class RuleInlandBuyContract {
        constructor(form, scope = null) {
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.no_set = ['created_at', 'supplier', 'contract_type'];
			{{--this.contract_types = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getRuleInlandBuyContractTemplates())->get());--}}
			this.contract_types = @json(\App\Model\Common\ReportTemplate::getRuleInlandBuyContractTemplates());
			this.buy_templates = {
				{{ \App\Model\Common\ReportTemplate::HDNT_MUA_HANG_THIEN_MA }}: @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HDNT_MUA_HANG_THIEN_MA)).template,
				{{ \App\Model\Common\ReportTemplate::HDNT_MUA_HANG_DO_LUONG }}: @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HDNT_MUA_HANG_DO_LUONG)).template,
				{{ \App\Model\Common\ReportTemplate::HDNT_MUA_HANG_VAT_LIEU_HAN }}: @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HDNT_MUA_HANG_VAT_LIEU_HAN)).template,
{{--				{{ \App\Model\Common\PrintTemplate::HDNT_MUA_HANG_VAT_LIEU_HAN }}: @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HDNT_MUA_HANG_VAT_LIEU_HAN)).template,--}}
			};
			this.annex_template = @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::PL_HDNT_MUA_HANG)).template;
            this.scope = scope;
            if (form) {
                this.supplier = form.supplier;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this._contract_type = form.contract_type;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new RuleInlandBuyContractProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new RuleInlandBuyContractProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get deputy_id() {
            return this._deputy_id;
        }

        set deputy_id(value) {
            this._deputy_id = value;
            if (!this.supplier || !this.supplier.deputies || !this.supplier.deputies.length) return;
            let deputy = this.supplier.deputies.find(val => val.id == this.deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get supplier() {
            return this._supplier;
        }

        set supplier(value) {
            this._supplier = value;
            if (this._supplier) {
                this.account_number = this._supplier.account_number;
                this.account_name = this._supplier.account_name;
                this.bank_name = this._supplier.bank_name;
                this.bank_province_id  = this._supplier.bank_province_id;
                this.bank_branch = this._supplier.bank_branch;
                this.supplier_banks = value.supplier_banks;
            }
        }

        get submit_data() {
            return {
                parent_contract_id: this.parent_contract_id,
                supplier_id: this.supplier_id,
                vat_percent: this._vat_percent || 0,
                template: this.template,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                supplier_type: this.supplier.type,
                company_account_id: this.company_account_id,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                supplier_bank_id: this.supplier_bank_id,
                contract_type: this.contract_type,
                template: this.template,
                products: this.products.map(val => val.submit_data)
            };
        }

        get contract_type() {
            return this._contract_type;
        }

        set contract_type(value) {
            this._contract_type = value;
            // this.template = this.buy_templates[this.contract_type];
            if(value) this.template = this.contract_types.find(val => val.id == value).template;

            if (this.scope) this.scope.$applyAsync();
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
