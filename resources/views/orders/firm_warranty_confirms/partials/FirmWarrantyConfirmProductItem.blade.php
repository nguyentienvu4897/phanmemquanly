<script>
    class FirmWarrantyConfirmProductItem extends BaseChildClass {
        before (form) {
            this.no_set = ['amount'];
        }

        after (form) {
        }

        get qty() {
            return this._qty ? this._qty.toLocaleString('en') : '';
        }

        set qty(value) {
            this._qty = parseNumberString(value);
        }

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this._price_dot : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 2)) : 0;
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 2);
        }


        get amount() {
            return (this._price || 0) * this.qty;
        }

        get canReject () {
            return this.status == 0;
        }

        reject = () => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/firm_warranty_confirms/${this.id}/rejectItem`,
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        self.status = response.data.status;
                        toastr.success('Thành công!');
                        self.parent.parent.scope.$applyAsync();
                    } else {
                        toastr.success('Có lỗi xảy ra!');
                    }
                }
            }, self.parent.parent.scope);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty || 0,
                note: this.note,
                price: this._price || 0,
                amount: this.amount || 0
            }
        }



    }
</script>
