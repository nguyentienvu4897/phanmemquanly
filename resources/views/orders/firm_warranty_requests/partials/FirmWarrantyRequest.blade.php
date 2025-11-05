<script>
    class FirmWarrantyRequest extends BaseClass {

        before (form) {
            this.no_set = ['created_at'];
        }

        after (form) {

        }

        get search () {
            return {
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id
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

        get department_creator() {
            return this.employee_create ? this.employee_create.info.department.name : DEFAULT_USER.department_name;
        }

        set products(value) {
            if (value) this._products = value.map(val => new FirmWarrantyRequestProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        set brand_id(value) {
            this._brand_id = value;
            this.products = [];
        }

        get brand_id() {
            return this._brand_id;
        }

        changeBrand () {
            this.manufacture_id = '';
            this.manufacture_name = '';
            this.approver = null;
        }

        changeForm () {
            this.products = [];
        }

        get submit_data() {
            return {
                approver_id: this.approver ? this.approver.id : null,
                brand_id: this.notification ? this.notification.brand_id : this.brand_id,
                manufacture_id: this.manufacture_id,
                note: this.note,
                approver_comment: this.approver_comment,
                send_company_id: this.send_company_id,
                products: this.products.map(val => val.submit_data),
            }
        }

        addProduct(product) {
            let new_item = new FirmWarrantyRequestProduct({
                ...product,
            }, this);
            new_item.unit_id = new_item.units[0].unit_id;
            new_item.unit_name = new_item.units[0].name;
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }


    }
</script>
