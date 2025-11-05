<script>
    class ServiceQuotationItemProduct {
        constructor(product, parent, mode = null) {
        	this.no_set = ['avatar', 'full_avatar', 'price', 'origin_price', 'warning_price_launch_date', 'total_price', 'unit', 'unit_coefficient', 'fancy_gallery'];
            this.parent = parent;
            this.fancy_id = randomString();
            this.qty = 1;
            this.mode = mode;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
                this._price = product.price;
                this._origin_price = product.origin_price;
                this._warning_price_launch_date = product.warning_price_launch_date;
                this.gallery = product.product_galleries;
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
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

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get prepick_qty() {
            return this._prepick_qty;
        }

        set prepick_qty(value) {
            this._prepick_qty = Number(value);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_name() {
            return this.unit ? this.unit.name : this._unit_name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get base_unit_qty() {
            return (this._quantity || 0) * Number(this.unit_coefficient || 1);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get display_prepick_qty() {
            if (!this.quotation.customer || !this.quotation.customer.id) return 0;
            return roundDown((this.prepick_qty || 0) / this.unit_coefficient);
        }

        get quotation() {
            if (this.parent instanceof ServiceQuotation) {
                return this.parent;
            } else {
                return this.parent.parent;
            }
        }

        get price() {
            if (this.quotation.mode === 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
                return (price_type.price || 0);
            }
        }

        get origin_price() {
            if (this.quotation.mode === 'show' && Number(this._origin_price)) return this._origin_price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
                return (price_type.price || 0);
            }
        }

        get discount() {
            if(this.mode !== 'sq_item' || !this.parent || !this.parent.parent) return 0;
            if(this.parent.parent.status != 1 && this.parent.is_tp_product) { // chưa duyệt
                this._discount = this.parent.parent.old_customer_discount_supplies_percent/100 * this.total_price_before_discount;
            } else if (!this.parent.is_tp_product) {
                this._discount = 0;
            }
            return this._discount || 0;
        }

        set discount(value) {
            if(this.mode !== 'sq_item' || !this.parent || !this.parent.parent) {
                this._discount = 0;
                return;
            }
            if(this.parent.parent.status != 1 && this.parent.is_tp_product) { // chưa duyệt
                this._discount = this.parent.parent.old_customer_discount_supplies_percent/100 * this.total_price_before_discount;
            } else if (!this.parent.is_tp_product) {
                this._discount = 0;
            }
            this._discount = value;
        }

        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        get total_price_before_discount() {
            return (this.origin_price || 0) * this.qty;
        }

        get total_price() {
            return this.total_price_before_discount - this.discount;
        }

        get submit_data() {
            let price = this.qty ? this.total_price / this.qty : 0;
            return {
                product_id: this.product_id,
                product_attributes: this.attribute_products,
                unit_id: this.unit_id,
                qty: this._qty,
                discount: this.discount,
                origin_price: this.origin_price,
                price: price,
                total_price: this.total_price,
                note: this.note,
            }
        }

        get fancy_gallery() {
            let result = '';
            result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${this.full_avatar}">
                                <img src="${this.avatar}" class="fancybox" style="width: 50px"/>
                                </a>`;
            this.gallery.forEach((img) => {
                result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${img.url}"></a>`;
            })
            return result;
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.quotation.mode == 'edit' ? this.brand.name : this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.quotation.mode == 'edit' ? this.origin.name : this.origin_name}</div>
            <div><b>Mã hàng:</b> ${ this.code }</div>
            `;
            // if (!this.attribute_products || !this.attribute_products.length) return result + (this.extend_attributes || '');
            // result = result + parseJson(this.attribute_products).map(function(val) {
            //     return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            // }).join("<br>");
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
