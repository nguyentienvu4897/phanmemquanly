<script>
    class QuotationProduct {
        constructor(product, quotation, type = 'product') {
        	this.no_set = [
				'avatar', 'full_avatar', 'price', 'sale_max_percent', 'warning_price_launch_date', 'total_amount_before_liquidation',
				'total_amount', 'amount_after_sale', 'unit', 'unit_coefficient', 'calculated_promo', 'total_liquidation_sale', 'fancy_gallery'
			];
            this.type = type;
            this.quotation = quotation;
            this.fancy_id = randomString();
            this.quantity = 1;
            if (product) {
                this.calculated_promo = product.calculated_promo;
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
                this.quantity = product.quantity || 1;
                this._price = product.price;
                this._warning_price_launch_date = product.warning_price_launch_date;
                this.gallery = product.product_galleries;
                this.image = product.image;
            }
            if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get quantity() {
            return this._quantity ? this._quantity.toLocaleString('en') : '';
        }

        set quantity(value) {
            this._quantity = parseNumberString(value);
            this.setPromo();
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

        get tmp_price() {
            return this._tmp_price;
        }

        set tmp_price(value) {
            this._tmp_price = Number(value);
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
            this.setPromo();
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

        get display_join_qty() {
            return roundDown((this.join_qty || 0) / this.unit_coefficient);
        }

        get display_prepick_qty() {
            if (!this.quotation.customer || !this.quotation.customer.id) return 0;
            return roundDown((this.prepick_qty || 0) / this.unit_coefficient);
        }

        get price() {
            if (this.quotation.mode == 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
                return (price_type.price || 0);
            }
        }

        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        get total_amount() {
            return (this.price || 0) * (this._quantity || 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                tmp_product_id: this.tmp_product_id,
                product_name: this.name,
                product_attributes: this.attribute_products,
                unit_id: this.unit_id,
                quantity: this._quantity,
                price: this.price,
                total_amount: this.total_amount,
                note: this.note,
                promo_campaign_id: this.promo_campaign ? this.promo_campaign.id : null,
				price_before_liquidation: this.price_before_liquidation,
				rate_liquidation: this.rate_liquidation,
				liquidation_sale: this.liquidation_sale,
				total_liquidation_sale: this.total_liquidation_sale,
				total_amount_before_liquidation: this.total_amount_before_liquidation,
                calculated_promo: this.calculated_promo.map(val => val.submit_data)
            }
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
            <div><b>Thương hiệu:</b> ${this.quotation.mode == 'edit' ? this.brand.name : this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.quotation.mode == 'edit' ? this.origin.name : this.origin_name}</div>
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

        get promo_campaign() {
            return this._promo_campaign;
        }

        set promo_campaign(value) {
            this._promo_campaign = value;
            this.setPromo();
        }

        get rowspan() {
            return this.calculated_promo.reduce((acc, cur) => {
                return acc + cur.rowspan;
            }, this.calculated_promo.length + 2);
        }

        get calculated_promo() {
            return this._calculated_promo || [];
        }

        set calculated_promo(value) {
            this._calculated_promo = (value || []).map(val => new QuotationProductPromoGroup(val, this));
            this.quotation.calculatePromo();
        }

        calculatePromo(campaign) {
            if (!campaign) return;
            let result = [];
            let product = campaign.products.find(val => val.product_id == this.product_id);
            if (product) {
                let checkpoints = product.checkpoints;
                checkpoints.sort((a, b) => {
                    return b.base_unit_qty - a.base_unit_qty;
                });
                let qty = this.base_unit_qty;
                checkpoints.forEach(checkpoint => {
                    let coefficient = Math.floor(qty / checkpoint.base_unit_qty);
                    if (coefficient > 0) {
                        let clone_groups = clone(checkpoint.groups);
                        clone_groups.forEach(g => {
                            g.options.forEach(o => {
                                o.qty *= coefficient;
                            })
                        })
                        let used = checkpoint.base_unit_qty * coefficient;
                        qty -= used;
                        let obj = {
                            qty: Math.floor(used / this.unit_coefficient),
                            unit_name: this.unit_name,
                            groups: clone_groups
                        }
                        result = [...result, obj];
                    }
                })
            }
            return result;
        }

        setPromo() {
            if (!this._promo_campaign || !this._promo_campaign.products) return this.calculated_promo = [];
            let old = this.calculated_promo;
            let all = this.calculatePromo(this._promo_campaign);
            this.calculated_promo = all.reduce((acc, cur) => {
                return [...acc, ...cur.groups];
            }, [])

            this.calculated_promo.forEach(group => {
                let exist = old.find(val => val.promo_group_id == group.promo_group_id);
                if (exist) group.selected_option = exist.selected_option;
            })
        }
    }
</script>
