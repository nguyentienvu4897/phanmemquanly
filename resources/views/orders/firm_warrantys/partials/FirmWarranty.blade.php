<script>
    class FirmWarranty extends BaseClass {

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
            if (value) this._products = value.map(val => new FirmWarrantyProduct(val, this));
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

        clearRequest () {
            this.firm_warranty_request_id = '';
            this.firm_warranty_request_code = '';
            this.products = [];
        }

        get submit_data() {
            return {
                approver_request_id: this.approver_request_id,
                brand_id: this.notification ? this.notification.brand_id : this.brand_id,
                manufacture_id: this.manufacture_id,
                note: this.note,
                firm_warranty_request_id: this.firm_warranty_request_id,
                firm_warranty_request_code: this.firm_warranty_request_code,
                supplier_id: this.supplier_id,
                content: this.content,
                products: this.products.map(val => val.submit_data),
            }
        }

        addProduct(product) {
            let new_item = new FirmWarrantyProduct({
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
