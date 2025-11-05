<script>
    class PromoCampaign {

        constructor(form, mode = 'edit') {
			this.no_set = ['from_date', 'to_date'];
			this.all_companies = @json(\App\Model\Common\Company::getAll());
			this.all_customer_groups = @json(\App\Model\Sale\CustomerGroup::getForSelect());
			this.all_departments = @json(\App\Model\Common\Department::getForSelect());
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this._from_date = form.from_date;
            this._to_date = form.to_date;
            this.status = this.status || 1;
            this.scope = this.scope || 1;
            this.customers = this.customers || 1;
            this.sellers = this.sellers || 1;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PromoCampaignProduct(val, this));
        }

        get available_departments() {
            if (!this.companies) return this.all_departments;
            return this.all_departments.filter(d => arrayInclude(this.companies, d.company_id));
        }

        reloadDepartments() {
            let valid = this.available_departments.map(d => d.id);
            this.departments = (this.departments || []).filter(d => arrayInclude(valid, d));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new PromoCampaignProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        checkExist(product_id) {
            return this.products.find(val => val.product_id == product_id);
        }

        get submit_data() {
            return {
                name: this.name,
                code: this._code,
                from_date: this._from_date,
                to_date: this._to_date,
                scope: this.scope,
                companies: this.companies,
                customers: this.customers,
                customer_groups: this.customer_groups,
                sellers: this.sellers,
                departments: this.departments,
                note: this.note,
                status: this.status,
                products: this.products.map(val => val.submit_data)
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
