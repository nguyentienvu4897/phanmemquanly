<script>
    class SelfInventory {
        constructor(object, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'products', 'warehouses', 'company_rentals'];
            this.employees = @json(\App\Employee::getForSelect());
            this.mode = options.mode;
            this.scope = options.scope;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._created_at = object.created_at;
                this.products = object.products;
            }
            this._warehouses = (object.warehouses || []).map(val => val.id);
            this._company_rentals = (object.company_rentals || []).map(val => val.id);
        }

        get can_add_product () {
            return !this.self_inventory_request_id;
        }

        get has_parent () {
            return this.self_inventory_request_id || this.self_inventory_request_all_id;
        }

        get parent () {
            if (this.self_inventory_request_id) return {code: this.self_inventory_request_code, id: this.self_inventory_request_id}
            if (this.self_inventory_request_all_id) return {code: this.self_inventory_request_all_code, id: this.self_inventory_request_all_id}
            return {};
        }

        get parent_link () {
            if (this.self_inventory_request_id) return '/admin/warehouse/self_inventory_requests/'+ this.self_inventory_request_id +'/show';
            if (this.self_inventory_request_all_id) return '/admin/warehouse/self_inventory_request_alls/'+ this.self_inventory_request_all_id +'/show';
            return '';
        }

        get created_at() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get inventory_time() {
            if (!this.inventory_date) return moment().format('DD/MM/YYYY');
            return moment(this.inventory_date, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new SelfInventoryProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new SelfInventoryProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }


        get members() {
            return this._members || [];
        }

        set members(value) {
            this._members = (value || []).map(val => new SelfInventoryMember(val, this));
        }

        addMember() {
            if (!this._members) this._members = [];
            this._members.push(new SelfInventoryMember({}, this));
        }

        removeMember(index) {
            this._members.splice(index, 1);
        }

        checkProductExist(product) {
            return this.products.find(val => val.product_id == product.id);
        }

        get warehouses() {
            return this._warehouses;
        }

        set warehouses(value) {
            this._warehouses = value;
            this._products = [];
        }

        set company_rentals (value) {
            this._company_rentals = value;
            this._products = [];
        }

        get company_rentals () {
            return this._company_rentals;
        }

        set other_products (value) {
            this._other_products = (value || []).map(val => new SelfInventoryOtherProduct(val, this));
        }

        get other_products () {
            return this._other_products || [];
        }

        addOtherProduct () {
            if (!this._other_products) this._other_products = [];
            this._other_products.push(new SelfInventoryOtherProduct({type: 'new'}, this));
        }

        removeOtherProduct (index) {
            this._other_products.splice(index, 1);
        }

        get submit_data() {
            return {
                self_inventory_request_all_id: this.self_inventory_request_all_id,
                self_inventory_request_id: this.self_inventory_request_id,
                warehouses: this.warehouses,
                company_rentals: this.company_rentals,
                note: this.note,
                comment: this.comment,
                approver_id: this.approver_id,
                products: this.products.map(val => val.submit_data),
                members: this.members.map(val => val.submit_data),
                other_products: this.other_products.map(val => val.submit_data)
            }
        }

        get submit_data_result () {
            return {
                products: JSON.stringify(this.products.map(val => val.submit_data)),
                other_products: JSON.stringify(this.other_products.map(val => val.submit_data))
            }
        }

        get data_to_get_stock() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.data_to_get_stock];
            }, [])
        }

        updateInStock(data) {
            this.products.forEach(product => {
                product.positions.forEach(position => {
                    position.details.forEach(detail => {
                        let exist = data.find(val => val.product_id == product.product_id && val.position_id == position.position_id && val.import_lot_id == detail.import_lot_id);
                        if (exist) detail.qty = exist.unit_qty;
                        else detail.qty = 0;
                    })
                    position.details = position.details.filter(val => val.qty > 0);
                })
                product.positions = product.positions.filter(val => val.details.length)
            })
            this.products = this.products.filter(val => val.positions.length);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get result_documents() {
            return (this.result_attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
