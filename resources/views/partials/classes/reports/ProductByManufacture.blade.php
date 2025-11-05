@include('partials.classes.reports.ProductByManufactureDetail')
<script>
    class ProductByManufacture {

        constructor(object) {
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductByManufactureDetail(val, this));
        }

        get products() {
            return this._products;
        }

    }
</script>
