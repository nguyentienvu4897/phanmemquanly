<script>
    class ServiceContractAdditionAnnexItem extends BaseChildClass {

        before(form) {
            this.products = [];
            this.no_set = ['workdays'];
        }

        after(form) {

        }

        get price_type () {
            return this.parent.price_type;
        }

        get parent_contract () {
            return this.parent.parent_contract;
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
            this.price = serviceLevel ? serviceLevel.base_price : 0;
            this.cost_price = serviceLevel ? serviceLevel.cost_price : 0;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get price() {
            return this._price || 0;
        }

        set price(value) {
            this._price = Number(value);
        }

        get total_discount() {
            return this._total_discount ? this._total_discount.toLocaleString('en') : 0;
        }

        set total_discount(value) {
            value = parseNumberString(value);
            this._total_discount = Number(value);
        }

        get work_price() {
            return this.price * this.qty;
        }

        get total_price() {
            return (this.price * this.qty) - (this._total_discount || 0);
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ServiceContractAdditionAnnexItemProduct(val, this));
        }

        get total_extra_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_extra_cost;
            }, 0);
        }

        get payed_cost () {
            let product_total_price = 0;
            (this._products || []).forEach(function (product) {
                product_total_price += product.total_price;
            });
            return product_total_price + this.total_price;
        }

        get workdays() {
            return this.qty * this.base_workdays;
        }


        get submit_data() {
            return {
                service_id: this.id,
                service_name: this.name,
                service_code: this.code,
                service_level_id: this.service_level_id,
                product_id: this.product_id,
                qty: this._qty,
                price: this.price,
                cost_price: this.cost_price,
                base_workdays: this.base_workdays,
                total_discount: this._total_discount,
                total_price: this.total_price,
                workdays: this.workdays,
                sale_max_percent: this.sale_max_percent,
                coefficient_cost_price_service: this.coefficient_cost_price_service,
                products: this.products.map(val => val.submit_data)
            }
        }

        addProduct(product, qty = 1) {
            let exist = this.products.find(val => val.product_id == product.product_id);
            if (!exist) {
                let new_product = new ServiceContractAdditionAnnexItemProduct(product, this);
                new_product.qty = qty;
                this._products.push(new_product);
            } else {
                exist.qty += qty;
            }
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }
    }
</script>
