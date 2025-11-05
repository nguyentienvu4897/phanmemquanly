<script>
    class ServiceQuotationItem extends BaseChildClass {
        before(form) {
            this.qty = 1;
            this.no_set = ['workdays'];
        }
        after(form) {
            let serviceLevel = this.service_levels.find(obj => obj.id == this.service_level_id);
            this.key_words = serviceLevel ? JSON.parse(serviceLevel.key_word) : [];
            this.base_workdays = serviceLevel ? serviceLevel.quota_work : 1;
            this.origin_price = form.origin_price ? form.origin_price : (serviceLevel ? serviceLevel.base_price : 0);
            this.price = form.price ? form.price : (serviceLevel ? serviceLevel.base_price : 0);
            this.cost_price = form.cost_price ? form.cost_price : (serviceLevel ? serviceLevel.cost_price : 0);
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get is_tp_product() {
            if(!this.product_id) return 0;
            return this._is_tp_product;
        }

        set is_tp_product(value) {
            this._is_tp_product = !!value;
        }

        get origin_price() {
            return this._origin_price || 0;
        }

        set origin_price(value) {
            this._origin_price = value;
        }

        get price() {
            return this._price || 0;
        }

        set price(value) {
            this._price = value;
        }

        get discount() {
            if(this.parent.status != 1 && this.is_tp_product) { // chưa duyệt
                this._discount = this.parent.old_customer_discount_percent/100 * this.total_price_before_discount;
            } else if(!this.is_tp_product) {
                this._discount = 0;
            }
            return this._discount || 0;
        }

        set discount(value) {
            if(this.parent.status != 1 && this.is_tp_product) { // chưa duyệt
                this._discount = this.parent.old_customer_discount_percent/100 * this.total_price_before_discount;
            } else {
                this._discount = Number(value);
            }
        }

        get cost_price() {
            return this._cost_price || 0;
        }

        set cost_price(value) {
            this._cost_price = Number(value);
        }

        set base_workdays(value) {
            this._base_workdays = value || 1;
        }

        get base_workdays() {
            return this._base_workdays || 1;
        }

        get workdays() {
            return this.qty * this.base_workdays;
        }

        get total_price_before_discount() {
            return (this.origin_price || 0) * this.qty;
        }

        get total_price() {
            return this.total_price_before_discount - this.discount;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ServiceQuotationItemProduct(val, this, 'sq_item'));
        }

        get payed_cost () {
            let product_total_price = 0;
            (this._products || []).forEach(function (product) {
                 product_total_price += product.total_price;
            });
            return product_total_price + this.total_price;
        }

        set key_words(value) {
            this._key_words = value || [];
        }

        get key_words() {
            return this._key_words || [];
        }

        onChangeLevel() {
            let serviceLevel = this.service_levels.find(obj => obj.id == this.service_level_id);
            this.key_words = serviceLevel ? JSON.parse(serviceLevel.key_word) : [];
            this.base_workdays = serviceLevel ? serviceLevel.quota_work : 1;
            this.origin_price = serviceLevel ? serviceLevel.base_price : 0;
            this.cost_price = serviceLevel ? serviceLevel.cost_price : 0;
        }

        onChangeTpProduct() {
            this.discount = 0;
            this.products = this._products;
        }

        addProduct(product, qty = 1) {
            let exist = false;
            if (!this._products) this._products = [];
            for (let i = 0; i < this.products.length; i++) {
                if (this.products[i].product_id == product.id) {
                    this.products[i]._qty += qty;
                    exist = true;
                    break;
                }
            }
            if (!exist) {
                product.qty = qty;
                let new_product = new ServiceQuotationItemProduct(product, this, 'sq_item');
                this._products.push(new_product);
            }
        }

        removeProduct(index) {
            this.products.splice(index, 1);
            if(this.scope) {
                for (const key in this.scope.errors) {
                    if (key.startsWith('items')) delete this.scope.errors[key];
                }
            }
        }

        get submit_data() {
            let price = this.qty ? this.total_price / this.qty : 0;
            return {
                service_id: this.id,
                service_level_id: this.service_level_id,
                product_id: this.product_id,
                qty: this._qty,
                is_tp_product: this.is_tp_product,
                discount: this.discount,
                origin_price: this.origin_price,
                price: price,
                cost_price: this.cost_price,
                total_price: this.total_price,
                payed_cost: this.payed_cost,
                base_workdays: this.base_workdays,
                workdays: this.workdays,
                note: this.note,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
