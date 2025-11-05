<script>
    class ProductArriving extends BaseChildClass {
        before() {
			this.decimal = ['in_stock', 'prepick_qty', 'employee_order', 'stock_order',
				'inland_employee_order', 'inland_stock_order', 'other_employee_order'];
		}

		after() {
			this.unit = this.units[0].unit_id;
        }

        get coefficient() {
            let unit = this.units.find(val => val.unit_id == this.unit);
            if (!unit) return 0;
            return unit.unit_coefficient;
        }

        get display_in_stock() {
            return roundDown((this._in_stock || 0) / this.coefficient, 2);
        }

        get display_prepick_qty() {
            return roundDown((this._prepick_qty || 0) / this.coefficient, 2);
        }

		get display_employee_order() {
            return roundDown((this._employee_order || 0) / this.coefficient, 2);
        }

		get display_stock_order() {
            return roundDown((this._stock_order || 0) / this.coefficient, 2);
        }

		get display_inland_employee_order() {
            return roundDown((this._inland_employee_order || 0) / this.coefficient, 2);
        }

		get display_inland_stock_order() {
            return roundDown((this._inland_stock_order || 0) / this.coefficient, 2);
        }

		get display_other_employee_order() {
            return roundDown((this._other_employee_order || 0) / this.coefficient, 2);
        }
    }
</script>
