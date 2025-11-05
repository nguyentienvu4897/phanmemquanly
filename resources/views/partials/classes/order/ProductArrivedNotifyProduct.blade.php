@include('partials.classes.order.ProductArrivedNotifyProductDetail2')
<script>
    class ProductArrivedNotifyProduct {
        constructor(item, parent = null) {
        	this.no_set = ['qty_in_contract', 'arrived_qty'];
            this.set_on_product = ['product_id', 'unit_id', 'product_name','vat_percent1', 'code', 'model_name', 'unit_name', 'supplier_price', 'total_amount_vat', 'inland_buy_contract_product_id'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this.need_contract = !!this.need_contract;
            }
            this.parent = parent;
        }

        set product(value) {
            this._product = value;
            for (let key in value) {
                if (this.set_on_product.includes(key)) this[key] = value[key];
            }
        }

        get product() {
            return this._product || {};
        }

        set details(value) {
            this._details = (value || []).map(val => new ProductArrivedNotifyProductDetail(val, this));
        }

        get details() {
            return this._details || [];
        }

        get contract_qty() {
            return this.details.reduce((acc, cur) => {
                return acc + roundNumber(cur.qty,2);
            }, 0)
        }

        get submit_data() {
            return {
                qty_arrived: this.contract_qty,
                qty: this.qty,
                product_id: this.product_id,
                inland_buy_contract_product_id: this.id,
                product_code: this.code,
                product_name: this.product_name,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                arrived: true,
                details: this.details.map(val => val.submit_data)
            }
        }

        get rowspan() {
            return this.details.length + 1;
        }
    }
</script>
