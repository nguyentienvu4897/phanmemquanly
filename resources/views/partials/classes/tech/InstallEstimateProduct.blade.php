<script>
    class InstallEstimateProduct extends BaseChildClass {

        before(form) {

        }

        after(form) {

        }

        get base_recipe_work_norm() {
			if (this.mode == 'show') return this._base_recipe_work_norm;
            if (this.product) return Number(this.product.norm);
            return 0;
        }

		set base_recipe_work_norm(value) {
			this._base_recipe_work_norm = Number(value);
		}

        get recipe_work_norm() {
            return this.base_recipe_work_norm * Number(this.unit_coefficient);
        }

        get recipe_total_work_norm() {
            return this.recipe_work_norm * this.qty;
        }

		get total_work_norm_price() {
			return this.recipe_total_work_norm * this.parent.work_price;
		}

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                model_id: this.model_id,
                product_name: this.product_name,
                code: this.code,
                model_name: this.model_name,
                unit_name: this.unit_name,
                unit_coefficient: this.unit_coefficient,
				qty: this.qty,
				base_recipe_work_norm: this.base_recipe_work_norm,
            }
        }
    }
</script>
