<script>
    class ProjectQuotationTabProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['price', 'sale_max_percent', 'warning_price_launch_date', 'total_cost', 'unit', 'unit_coefficient', 'cost_after_extra', 'price_with_extra'];
            this.number = ['extra_cost'];
			this.fancy_id = randomString();
        }

        after(form) {
            this.qty = form.qty || 1;
            this._price = form.price;
            this.gallery = form.product_galleries;
            if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;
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

        get join_qty() {
            return this._join_qty;
        }

        set join_qty(value) {
            this._join_qty = Number(value);
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
            this.parent.parent.calculateProducts();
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
            return (this._qty || 0) * Number(this.unit_coefficient || 1);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get display_join_qty() {
            return roundDown((this.join_qty || 0) / this.unit_coefficient);
        }

        get display_prepick_qty() {
            if (!this.parent.customer || !this.parent.customer.id) return 0;
            return roundDown((this.prepick_qty || 0) / this.unit_coefficient);
        }

        get price() {
            if (this.parent.mode == 'show') return this._price;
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
            return (this.price || 0) * (this._qty || 0);
        }

        get cost_after_extra() {
            return this.total_cost + (this._extra_cost || 0);
        }

        get price_with_extra() {
            return Math.round(this.cost_after_extra / this.qty);
        }

        set fancy_gallery(value) {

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
				this.unit_id == product.unit_id);
		}

        get submit_data() {
            return {
                product_id: this.product_id,
				tmp_product_id: this.tmp_product_id,
                unit_id: this.unit_id,
                qty: this._qty,
                price: this.price,
                extra_cost: this._extra_cost || 0,
				price_with_extra: this.price_with_extra,
                note: this.note
            }
        }
    }
</script>
