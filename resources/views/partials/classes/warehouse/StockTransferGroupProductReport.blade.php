
<script>
    class StockTransferGroupProductReport {

        constructor(object) {
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get display_product_cate () {
            let idArray = JSON.parse(this.product_cate);
            if (!Array.isArray(idArray)) {
                return this.product_cate ? cates.find(val => val.id == this.product_cate).name : '-';
            }
            return cates.find(val => val.id == idArray[0]).name;
        }


    }
</script>
