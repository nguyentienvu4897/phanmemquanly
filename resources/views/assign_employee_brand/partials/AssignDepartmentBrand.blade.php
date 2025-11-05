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

        get submit_data() {
            return {
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                manufactures: this.manufactures.map(val => val.submit_data)
            }
        }

    }
</script>
