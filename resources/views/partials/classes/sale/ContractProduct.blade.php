<script>
    class ContractProduct extends BaseChildClass {

		before(form) {
			this.no_set = ['avatar', 'full_avatar', 'total_amount', 'amount_after_sale', 'calculated_promo'];
			this.fancy_id = randomString();
			this.calculated_promo = form.calculated_promo;
		}

		after(form) {
			this._avatar = form.avatar;
			this._full_avatar = form.full_avatar;
			this.quantity = form.quantity || 1;
			this.gallery = form.product_galleries;
			this.sale_percent = form.sale_percent;

		}

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get quantity() {
            if (this.in_combo) return this.in_combo_qty;
            return this._quantity || 0;
        }

        set quantity(value) {
            this._quantity = parseNumberString(value);
        }

        get in_combo_qty() {
            let qty = 0;
            this.parent.combo_campaigns.forEach(c => {
                c.products.forEach(p => {
                    if (p.product_id == this.product_id) qty += p.qty;
                })
            })
            return qty;
        }

        get total_amount() {
            return (this.price || 0) * (this.quantity || 0);
        }

        get extra_cost() {
            return this._extra_cost ? this._extra_cost.toLocaleString('en') : 0;
        }
        set extra_cost(value) {
            value = parseNumberString(value);
            this._extra_cost = roundNumber(parseNumberString(value), 0);
        }

        get amount_after_extra() {
            return roundNumber(this.total_amount + this._extra_cost, 0);
        }

		get price_after_extra() {
			if (!this.quantity) return 0;
			return this.amount_after_extra / this.quantity;
		}

        get submit_data() {
            return {
                avatar: this._avatar,
                product_id: this.product_id,
                product_name: this.product_name,
                quantity: this.quantity,
                price: this.price,
                total_amount: this.total_amount,
                extra_cost: this._extra_cost,
                note: this.note,
                model_name: this.model_name,
                model_id: this.model_id,
                product_attributes: this.product_attributes,
                product_videos: this.product_videos,
                product_galleries: this.product_galleries,
                product_categories: this.product_categories,
                extend_attributes: this.extend_attributes,
                standard_accessories: this.standard_accessories,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                product_type: this.product_type,
                serial_number: this.serial_number,
                code: this.code,
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id,
                origin_id: this.origin_id,
                brand_name: this.brand_name,
                manufacture_name: this.manufacture_name,
                origin_name: this.origin_name,
                group_id: this.group_id,
                norm: this.norm,
                guarantee: this.guarantee,
                guarantee_type: this.guarantee_type,
            }
        }

        get fancy_gallery() {
            let result = '';
            result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${this.avatar}">
                                <img src="${this.avatar ?? '/images/noimage.png'}" class="fancybox" style="width: 50px"/>
                                </a>`;

            if (Array.isArray(this.gallery)) {
                this.gallery.forEach((img) => {
                    result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${img.url}"></a>`;
                })
            }

            return result;
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.origin_name}</div>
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
            return this.product_id == product.product_id && this.product_id != null && this.price == product.price && this.unit_id == product.unit_id;
        }

        isConflictWith(product) {
            return this.product_id == product.product_id && this.product_id != null && (this.price != product.price || this.unit_id != product.unit_id);
        }

        get base_unit_qty() {
            return (this._quantity || 0) * Number(this.unit_coefficient || 1);
        }

        get in_combo() {
            return this.parent.checkInCombo(this);
        }
    }
</script>
