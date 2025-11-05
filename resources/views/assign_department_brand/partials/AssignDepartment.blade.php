<script>
    class AssignDepartment {
        constructor(object) {
            this.no_set = ['created_at'];
            this.brands_default = @json(\App\Model\Product\Brand::getForSelect());
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (object.created_at) this._created_at = object.created_at;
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

        get brands() {
            return this._brands || [];
        }

        set brands(value) {
            this._brands = (value || []).map(val => new AssignDepartmentBrand(val, this));
        }

        addBrand() {
            if (!this._brands) this._brands = [];
            this._brands.push(new AssignDepartmentBrand({}, this));
        }

        removeBrand(index) {
            this._brands.splice(index, 1);
        }

        changeBrand(brand) {
            let brand_ids_current = this.brands.map(item => parseInt(item.brand_id));

            this.brands.forEach((item) => {
                item.brands = this.brands_default.filter(val => !brand_ids_current.includes(val.id) || val.id == parseInt(brand.brand_id))
            })

        }

        get submit_data() {
            return {
                note: this.note,
                brands: this.brands.map(val => val.submit_data)
            }
        }



    }
</script>
