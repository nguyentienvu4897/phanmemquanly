@include('customercare.warranty_repair_assign_tasks.WrAssignTaskExtendProductServiceItem')
<script>
    class WrAssignTaskExtendProductService extends BaseChildClass {
        before(form) {
            this.no_set = [
            ];
            this.rate_efforts = @json(\App\Model\Sale\Service::getRateEffort())
        }

        after(form) {
            if(this.parent.parent.mode == 'create') {
                this.note = '';
            }
            let service_level = this.rate_efforts.find(val => val.service_id == this.service_id && val.level_id == this.level_id);
            if (!this.rate_effort) this.rate_effort = service_level.quota_work || 1;
            if (!this.benefit_coefficient) this.benefit_coefficient = service_level.benefit_coefficient || 1;
            if (this.available_qty < 0) this.available_qty = 0;
            if (!this.qty) this.qty = this.available_qty;

        }

        set service_id(value) {
            this._service_id = value;
        }

        get service_id() {
            return this._service_id;
        }

        set level_id(value) {
            this._level_id = value;
        }

        get level_id() {
            return this._level_id;
        }

        set service_name(value) {
            this._service_name = value;
        }

        get service_name() {
            return this._service_name;
        }

        set level_name(value) {
            this._level_name = value;
        }

        get level_name() {
            return this._level_name;
        }



        set qty(value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
            this.parent.parent.calculateAllServices();
        }

        get qty() {
            return this._qty || 0;
        }



        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WrAssignTaskExtendProductServiceItem(val, this));
        }



        get submit_data() {
            return {
                service_id: this.service_id,
                level_id: this.level_id,
                service_name: this.service_name,
                level_name: this.level_name,
                qty: this.qty,
                note: this.note,
                rate_effort: this.rate_effort,
                benefit_coefficient: this.benefit_coefficient,
                products: this.products.map(product => product.submit_data)
            }
        }
    }
</script>
