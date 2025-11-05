<script>
    class DivisionMarketEmployee {
        constructor(object, parent = null) {
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.parent = parent;
        }

        get rowspan() {
            return this.provinces.length + 2;
        }

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            this._provinces = (value || []).map(val => new DivisionMarketDepartmentProvince(val, this));
        }

        addProvince() {
            if (!this._provinces) this._provinces = [];
            this._provinces.push(new DivisionMarketDepartmentProvince({}, this));
        }

        removePovince(index) {
            let self = this;
            this._provinces.splice(index, 1);
            if (self.parent.mode === 'create') {
                setTimeout(function() {
                    $('.province_id').trigger('change');
                }, 0);
            }
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                fullname: this.name,
                provinces: this.provinces.map(val => val.submit_data)
            }
        }

    }
</script>
