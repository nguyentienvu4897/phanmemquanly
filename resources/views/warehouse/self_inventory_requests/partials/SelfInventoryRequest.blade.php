<script>
    class SelfInventoryRequest {
        constructor(object, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'products'];
            this.employees = @json(\App\Employee::getForSelect());
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._created_at = object.created_at;
                this.products = object.products;
            }
            this._warehouses = (object.warehouses || []).map(val => val.id);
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
            this._products = (value || []).map(val => new SelfInventoryRequestProduct(val, this));
        }

        addProduct(product) {
            console.log(product);
            if (!this._products) this._products = [];
            this._products.push(new SelfInventoryRequestProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }


        get members() {
            return this._members || [];
        }

        set members(value) {
            this._members = (value || []).map(val => new SelfInventoryRequestMember(val, this));
        }

        addMember() {
            if (!this._members) this._members = [];
            this._members.push(new SelfInventoryRequestMember({}, this));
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


        get submit_data() {
            return {
                warehouses: this.warehouses,
                note: this.note,
                approver_id: this.approver_id,
                products: this.products.map(val => val.submit_data),
                members: this.members.map(val => val.submit_data),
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
