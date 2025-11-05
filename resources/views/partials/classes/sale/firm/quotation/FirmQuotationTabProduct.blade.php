<script>
    class FirmQuotationTabProduct extends BaseChildClass {

        before(form) {
            this.no_set = [''];
            this.number = ['in_stock', 'prepick_qty', 'join_qty', 'unit_id'];
			this.fancy_id = randomString();
            this.no_set = ['price', 'total_cost'];
        }

        after(form) {
            this.quantity = form.quantity || form.qty || 1;
            this._price = form.price;
            this.gallery = form.product_galleries;
            if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;

            this.image = form.image;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this._unit_id);
        }

        get unit_name() {
            return this.unit ? this.unit.name : this._unit_name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        set unit_coefficient(value) {

        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get base_unit_qty() {
            return (this._quantity || 0) * Number(this.unit_coefficient || 1);
        }

        get display_in_stock() {
            return roundDown((this._in_stock || 0) / this.unit_coefficient, 2);
        }

        get display_join_qty() {
            return roundDown((this._join_qty || 0) / this.unit_coefficient);
        }

        get display_prepick_qty() {
            if (!this.parent.customer || !this.parent.customer.id) return 0;
            return roundDown((this._prepick_qty || 0) / this.unit_coefficient);
        }

        get price() {
            if (this.parent.mode === 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.parent.price_type) || {};
                return (price_type.price || 0);
            }
        }

        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == this.parent.price_type) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        get total_cost() {
            return (this.price || 0) * (this._quantity || 0);
        }

        set fancy_gallery(value) {

        }

        get fancy_gallery() {
            let result = '';
            result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${this.avatar}">
                                <img src="${this.avatar ?? '/images/noimage.png'}" class="fancybox" style="width: 50px"/>
                                </a>`;
            this.gallery.forEach((img) => {
                result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${img.url}"></a>`;
            })
            return result;
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.parent.mode == 'edit' ? this.brand.name : this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.parent.mode == 'edit' ? this.origin.name : this.origin_name}</div>
            `;
            if (!this.attribute_products || !this.attribute_products.length) return result + (this.extend_attributes || '');
            result = result + parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
            return result;
        }

        get attributes() {
            if (!this.attribute_products || !this.attribute_products.length) return this.extend_attributes;
            return parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
        }

		isSameWith(product) {
			return (((this.product_id && this.product_id == product.product_id) ||
				(this.tmp_product_id && this.tmp_product_id == product.tmp_product_id)) &&
				this._unit_id == product.unit_id);
		}

        get quantity() {
            if (this._quantity_dot) return !isUndefined(this._quantity) ? this._quantity.toLocaleString('en') + this._quantity_dot : '';
            return !isUndefined(this._quantity) ? numberWithCommas(roundNumber(this._quantity, 2)) : '';
        }

        set quantity(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._quantity_dot = match_dot ? match_dot[0] : null;
            this._quantity = roundNumber(parseNumberString(value), 2);
        }


        get submit_data() {
            return {
                product_id: this.product_id,
				tmp_product_id: this.tmp_product_id,
                unit_id: this._unit_id,
                quantity: this._quantity,
                price: this.price,
                note: this.note
            }
        }
    }
</script>
