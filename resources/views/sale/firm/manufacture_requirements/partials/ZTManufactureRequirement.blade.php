@include('sale.firm.manufacture_requirements.partials.ZTManufactureRequirementProduct')
<script>
    class ZTManufactureRequirement {
        constructor(object) {
            this.no_set = ['created_at', 'set_time', 'sample_received', 'completed_received'];
            this.no_clear = [
                'no_set', 'no_clear', 'scope'
            ];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._set_time = object.set_time;
                this._sample_received = object.sample_received;
                this._completed_received = object.completed_received;
                if (object.created_at) this._created_at = object.created_at;
            }
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get created_time() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get set_time() {
            if (!this._set_time) return '';
            return moment(this._set_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set set_time(value) {
            if (!value) return this._set_time = null;
            this._set_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get sample_received() {
            if (!this._sample_received) return '';
            return moment(this._sample_received, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set sample_received(value) {
            if (!value) return this._sample_received = null;
            this._sample_received = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get completed_received() {
            if (!this._completed_received) return '';
            return moment(this._completed_received, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set completed_received(value) {
            if (!value) return this._completed_received = null;
            this._completed_received = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        set products(value) {
            this._products = (value || []).map(val => new ZTManufactureRequirementProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }

        get submit_data() {
            let data = {
                design_requirement_id: this.design_requirement_id,
                supplier_id: this.supplier_id,
                set_time: this.set_time,
                sample_received: this.sample_received,
                completed_received: this.completed_received,
                request: this.request,
                products: this.products.map(val => val.submit_data)
            }
            data = jsonToFormData(data);
            return data;
        }
    }
</script>
