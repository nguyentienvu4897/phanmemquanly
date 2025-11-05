
<script>
    class ProductByManufactureDetail extends BaseChildClass {
        get nhap_mua () {
            if(this.sum_import_qty_order_1 ||  this.sum_export_qty_order_1) {
                if((this.sum_import_qty_order_1 - this.sum_export_qty_order_1 ) < 0) return '-'
                return this.sum_import_qty_order_1 - this.sum_export_qty_order_1

            }
            return '-';
        }

        get xuat_ban () {
            if(this.sum_import_qty_order_2 ||  this.sum_export_qty_order_2) {
                if((this.sum_export_qty_order_2 - this.sum_import_qty_order_2) < 0) return '-'
                return this.sum_export_qty_order_2 - this.sum_import_qty_order_2
            }
            return '-';
        }

        get coefficient() {
            let unit = this.units.find(val => val.unit_id ==  this.units[0].unit_id);
            if (!unit) return 0;
            return unit.unit_coefficient;
        }

        get display_qty_after() {
            let qty_after = parseFloat(this.qty_before) + parseFloat(this.import_qty) + parseFloat(this.export_qty);
            return (qty_after !== 0) ? roundDown(Number(qty_after) / this.coefficient, 2).toLocaleString('en') : '-';
        }

        get display_product_type () {
            return PRODUCT_TYPES.find(val => val.id == this.product_type).name;
        }

        // get display_product_cate () {
        //     return cates.find(val => val.id == this.product_cate).name;
        // }

        get display_product_cate () {
            let idArray = JSON.parse(this.product_cate);
            if (!Array.isArray(idArray)) {
                return this.product_cate ? cates.find(val => val.id == this.product_cate).name : '-';
            }
            return cates.find(val => val.id == idArray[0]).name;
        }

    }
</script>
