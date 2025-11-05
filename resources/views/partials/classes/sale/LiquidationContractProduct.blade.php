<script>
    class LiquidationContractProduct extends ContractProduct {

		before(form) {
			this.no_set = ['avatar', 'full_avatar', 'total_amount', 'amount_after_sale', 'calculated_promo',
                'total_liquidation_sale', 'total_amount_before_liquidation'];
			this.raw_number = ['price_before_liquidation'];
			this.fancy_id = randomString();
			this.calculated_promo = form.calculated_promo;
		}

		get liquidation_sale() {
			if (this.mode == 'show') return this._liquidation_sale;
			return this.price_before_liquidation - this.price;
		}

		set liquidation_sale(value) {
			this._liquidation_sale = Number(value);
		}

		get total_liquidation_sale() {
			return this.liquidation_sale * this._quantity;
		}

		get total_amount_before_liquidation() {
			return this.price_before_liquidation * this._quantity;
		}

        get submit_data() {
            return {
                avatar: this._avatar,
                product_id: this.product_id,
                product_name: this.product_name,
                quantity: this.quantity,
				price_before_liquidation: this.price_before_liquidation,
				rate_liquidation: this.rate_liquidation,
				liquidation_sale: this.liquidation_sale,
				total_liquidation_sale: this.total_liquidation_sale,
				total_amount_before_liquidation: this.total_amount_before_liquidation,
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

        isSameWith(product) {
            return this.product_id == product.product_id && this.product_id != null && this.rate_liquidation == product.rate_liquidation && this.price == product.price && this.unit_id == product.unit_id;
        }

        isConflictWith(product) {
            return this.product_id == product.product_id && this.product_id != null && (this.rate_liquidation != product.rate_liquidation || this.price != product.price || this.unit_id != product.unit_id);
        }
    }
</script>
