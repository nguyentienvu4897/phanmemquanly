<script>
    class AssignDepartmentBrand {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get manufactures() {
            return this._manufactures || [];
        }

        set manufactures(value) {
            this._manufactures = (value || []).map(val => new AssignDepartmentBrandDetail(val, this));
        }

        addManufacture() {
            if (!this._manufactures) this._manufactures = [];
            this._manufactures.push(new AssignDepartmentBrandDetail({}, this));
        }

        removeManufacture(index) {
            this._manufactures.splice(index, 1);
        }

        get rowspan() {
            return this.manufactures.length + 2;
        }

        get brands() {
            let brand_ids_current = this.parent.brands.map(item => parseInt(item.brand_id));
            return this.parent.brands_default.filter(val => !brand_ids_current.includes(val.id) || val.id == this.brand_id)
        }

        get submit_data() {
            return {
                brand_id: this.brand_id,
                manufactures: this.manufactures.map(val => val.submit_data)
            }
        }

    }
</script>
