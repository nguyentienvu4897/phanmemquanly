<script>
    class ComboCategory {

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

        get is_old_campaign() {
            return this._is_old_campaign || false;
        }

        set is_old_campaign(value) {
            this._is_old_campaign = (value != 0);
        }

        get available_departments() {
            if (!this.companies) return this.all_departments;
            return this.all_departments.filter(d => arrayInclude(this.companies, d.company_id));
        }

        reloadDepartments() {
            let valid = this.available_departments.map(d => d.id);
            this.departments = (this.departments || []).filter(d => arrayInclude(valid, d));
        }

        get submit_data() {
            return {
                name: this.name,
                from_date: this._from_date,
                to_date: this._to_date,
                scope: this.scope,
                companies: this.companies,
                customers: this.customers,
                customer_groups: this.customer_groups,
                sellers: this.sellers,
                departments: this.departments,
                is_old_campaign: this.is_old_campaign,
                note: this.note,
                status: this.status,
                combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
                gifts: this.gifts.map(val => val.submit_data),
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get combo_campaigns() {
            return this._combo_campaigns || [];
        }

        set combo_campaigns(value) {
            this._combo_campaigns = (value || []).map(val => new ComboCampaign(val, this));
        }

        get gifts() {
            return this._gifts || [];
        }

        set gifts(value) {
            this._gifts = (value || []).map(val => new ComboCampaign(val, this));
        }

        addNewCampaign() {
            if(!this._combo_campaigns) this._combo_campaigns = []
            this._combo_campaigns.push(new ComboCampaign({}, this))
        }

        addGifts() {
            if(!this._gifts) this._gifts = []
            this._gifts.push(new ComboCampaign({type: '2'}, this))
        }

        removeCampaign(index) {
            this._combo_campaigns.splice(index, 1)
        }

        removeGift(index) {
            this._gifts.splice(index, 1)
        }
    }
</script>
