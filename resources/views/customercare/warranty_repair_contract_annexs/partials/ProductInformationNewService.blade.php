@include('customercare.warranty_repair_contract_annexs.partials.ProductInformationNewServiceItem')
<script>
    class ProductInformationNewService extends BaseChildClass {
        before(form) {
            this.no_set = ['total_cost', 'total_sell_price', 'total_price', 'price_after_extra',
                'price_after_discount', 'amount_after_extra',
                'amount_after_discount', 'amount_discount',
                'quantity'
            ];
            this.company = @json(auth()->user()->info->company);
        }

        after(form) {
            if (this.parent.parent.mode == 'create') {
                this._quantity = 0;
                this._price_extra = 0;
            } else {
                this._quantity = form.quantity;
                this._price_extra = form.price_extra;
            }
            if((this.parent.parent.mode == 'create' || this.parent.parent.mode == 'edit') && isUndefined(this.sale_percent)) {
                if(this.parent.type != 'ncck') {
                    this.sale_percent = this.company.old_customer_discount_percent;
                } else {
                    this.sale_percent = 0;
                }
            }

        }

        set service_id(value) {
            this._service_id = value;
        }

        get service_id() {
            return this._service_id;
        }

        set level_id(value) {
            this._level_id = value;
        }

        get level_id() {
            return this._level_id;
        }

        set service_name(value) {
            this._service_name = value;
        }

        get service_name() {
            return this._service_name;
        }

        set level_name(value) {
            this._level_name = value;
        }

        get level_name() {
            return this._level_name;
        }
        // đơn giá bán
        set price(value) {
            this._price = value;
        }

        get price() {
            return this._price || 0;
        }

        set quantity(value) {
            if (value > this.contract_qty) value = Math.max(this.contract_qty, 0);
            this._quantity = value;
            this.calculatePriceExtra();
        }

        get quantity() {
            return !isUndefined(this._quantity) ? this._quantity : 1;
        }

        calculatePriceExtra = () => {
            let extend = this.parent.parent.wr_service_contract?.extend_products.find(val => val.product_id == this.parent.product_id);
            if (!extend) return;
            let service = extend.services.find(val => val.service_id == this.service_id);
            let rate = (this._quantity || 0) / service.quantity;
            this._price_extra = rate * (service.price_extra || 0);
        }
        // thành tiền bán
        get total_sell_price() {
            return this.quantity * (this._price || 0);
        }

        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductInformationNewServiceItem(val, this));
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
                let new_product = new ProductInformationNewServiceItem(product, this);
                this._products.push(new_product);
            }
        }

        removeProduct(index) {
            this._products.splice(index, 1)
        }
        get amount_product_work_before_extra_maintain() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.total_price_origin || 0);
            }, 0);
        }

        get amount_product_maintain() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0);
            }, 0);
        }

        get amount_product_discount_maintain() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.amount_discount || 0);
            }, 0);
        }

        // phần này trên hợp đồng

        // Doanh số vượt trội
        set price_extra(value) {
            this._price_extra = value ? parseNumberString(value) : 0;
        }

        get price_extra() {
            return this._price_extra ? this._price_extra.toLocaleString('en') : 0;
        }

        // đơn giá sau gửi
        get price_after_extra() {
            return Number(this.price) + (this.quantity ? (Number(this._price_extra || 0) / this.quantity) : 0);
        }
        // đơn giá chiết khấu
        get price_after_discount() {
            return this.price_after_extra - (this.price_after_extra * this.sale_percent / 100);
        }

        // thành tiền sau Doanh số vượt trội
        get amount_after_extra() {
            return this.price_after_extra * this.quantity;
        }

        // thành tiền sau gửi sau chiết khấu
        get amount_after_discount() {
            return this.price_after_discount * this.quantity;
        }
        // thành tiền sau gửi sau chiết khấu
        get total_price() {
            return this.amount_after_extra - (this.tp_discount || 0);
        }

        // thành tiền chiết khấu
        get amount_discount() {
            return (this.amount_after_extra || 0) - (this.amount_after_discount || 0);
        }

        // tiền chiết khấu
        get tp_discount() {
            return this.sale_percent * this.amount_after_extra / 100
        }

        get price_extra_product() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur._price_extra || 0);
            }, 0);
        }

        get price_extra_amount() {
            return (this._price_extra || 0) + (this.price_extra_product || 0)
        }

        get submit_data() {
            return {
                service_id: this.service_id,
                level_id: this.level_id,
                service_name: this.service_name,
                level_name: this.level_name,
                price: this.price,
                quantity: this.quantity || 0,
                total_sell_price: this.total_sell_price,
                total_price: this.total_price,
                note: this.note,
                discount_cost: this.tp_discount,

                sale_percent: this.sale_percent,
                price_extra: this._price_extra || 0,
                price_after_extra: this.price_after_extra,
                price_after_discount: this.price_after_discount,
                amount_after_extra: this.amount_after_extra,
                amount_after_discount: this.amount_after_discount,
                amount_discount: this.amount_discount,
                sale_max_percent: this.sale_max_percent || 0,
                contract_qty: this.contract_qty || 0,


                products: this.products.map(product => product.submit_data)
            }
        }
    }
</script>
