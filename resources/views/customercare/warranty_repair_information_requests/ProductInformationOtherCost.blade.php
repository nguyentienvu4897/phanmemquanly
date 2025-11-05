<script>
    class ProductInformationOtherCost extends BaseChildClass {
        before(form) {
            this.no_set = ['not_free_price', 'sc_bh_price', 'total_price', 'repair_price', 'repair_price_before_vat'];
            this.company = @json(auth()->user()->info->company);
            this.has_wr_warranty = this.parent.has_wr_warranty;
        }

        after(form) {
            if (this.has_wr_warranty) {
                this._price = this.repair_price;
                this._warranty_price = 0;
                this._free_price = 0;
            }
        }

        set cost_id(value) {
            this._cost_id = value;
        }

        get cost_id() {
            return this._cost_id;
        }

        get cost_name() {
            const COST_NAMES = {
                1: "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
                2: "Chi phí lưu trú",
                3: "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
                4: "Chi phí khác",
                5: "Chi phí vận chuyển"
            }
            return COST_NAMES[this.cost_id];
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._price = (value || 0);
        }

        get warranty_price() {
            return this._warranty_price ? this._warranty_price.toLocaleString('en') : 0;
        }

        set warranty_price(value) {
            if (value) {
                value = parseNumberString(value);
                if (value < 0 || value > this._price) value = 0;
                this._warranty_price = (value || 0);
            } else {
                this._warranty_price = 0;
            }
        }

        get free_price() {
            return this._free_price ? this._free_price.toLocaleString('en') : 0;
        }

        set free_price(value) {
            value = parseNumberString(value);
            if (value < 0 || value > this._warranty_price) value = 0;
            this._free_price = (value || 0);
        }

        get not_free_price() {
            return (this._warranty_price || 0) - (this._free_price || 0);
        }

        get repair_price() {
            return (this._price || 0) - (this._warranty_price || 0);
        }

        get total_price() {
            return (this.not_free_price || 0) + (this.repair_price || 0);
        }

        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }

        // Doanh số vượt trội
        set repair_price_extra (value) {
            this._repair_price_extra = parseNumberString(value);
        }

        get repair_price_extra () {
            return this._repair_price_extra ? (this._repair_price_extra).toLocaleString('en') : 0;
        }

        // Doanh số vượt trội chi phí sửa chữa
        get repair_price_after_extra () {
            return this.repair_price + (this._repair_price_extra || 0)
        }

        // giảm giá chi phí sửa chữa
        set discount_value_repair (value) {
            if (value > this.repair_price_after_extra) value = this.repair_price_after_extra;
            this._discount_value_repair = parseNumberString(value);
        }

        get discount_value_repair () {
            return this._discount_value_repair ? (this._discount_value_repair).toLocaleString('en') : 0;
        }

        // giá chi phí sửa chữa sau giảm
        get repair_price_before_vat () {
            return this.repair_price_after_extra - (this._discount_value_repair || 0)
        }


        get submit_data() {
            return {
                cost_id: this.cost_id,
                price: this._price || 0,
                warranty_price: this._warranty_price,
                free_price: this._free_price,
                not_free_price: this.not_free_price,
                total_price: this.total_price,
                repair_price: this.repair_price,
                time_to_has: this.time_to_has,
                note: this.note,

                repair_price_extra: this._repair_price_extra || 0,
                discount_value_repair: this._discount_value_repair || 0,
                repair_price_before_vat: this.repair_price_before_vat || 0,
            }
        }
    }
</script>
