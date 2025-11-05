<script>
    class ServiceContractItemProduct {
        constructor(product, parent) {
        	this.no_set = ['avatar', 'full_avatar', 'total_price', 'product_price', 'unit'];
            this.parent = parent;
            this.fancy_id = randomString();
            this.qty = 1;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
            }
            if (this.parent.mode == 'show') {
                console.log(1);
                this.qty = this.root_qty;
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get total_discount() {
            return this._total_discount ? this._total_discount.toLocaleString('en') : 0;
        }

        set total_discount(value) {
            value = parseNumberString(value);
            this._total_discount = Number(value);
        }

        get total_extra() {
            return this._total_extra ? this._total_extra.toLocaleString('en') : 0;
        }

        set total_extra(value) {
            value = parseNumberString(value);
            this._total_extra = Number(value);
        }

        get product_price() {
            let price = parseNumberString(this.price);
            return (price || 0) * this.qty;
        }

        get total_price_before_discount() {
            let price = parseNumberString(this.price);
            return (price || 0 )* this.qty;
        }

        get total_price() {
            let price = parseNumberString(this.price);
            return (((price || 0 )* this.qty) - (this._total_discount || 0)) + (this._total_extra || 0);
        }

        get total_extra_cost() {
            return (this._total_extra || 0);
        }

        get submit_data() {
            return {
                quotation_item_product_id: this.quotation_item_product_id,
                total_discount: this._total_discount,
                total_extra: this._total_extra
            }
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.origin_name}</div>
            `;
            return result;
        }

        get attributes() {
            if (!this.attribute_products || !this.attribute_products.length) return this.extend_attributes;
            return parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
        }
    }
</script>
