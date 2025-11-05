<script>
    class FirmWarrantyConfirmProductCost extends BaseChildClass {
        before (form) {
            this.no_set = [];

        }

        after (form) {

        }

        get amount() {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        set amount(value) {
            this._amount = parseNumberString(value);
        }

        get amount_confirm() {
            return this._amount_confirm ? this._amount_confirm.toLocaleString('en') : '';
        }

        set amount_confirm(value) {
            this._amount_confirm = parseNumberString(value);
        }

        get amount_foreign() {
            return this._amount_foreign ? this._amount_foreign.toLocaleString('en') : '';
        }

        set amount_foreign(value) {
            this._amount_foreign = parseNumberString(value);
        }

        get amount_foreign_confirm() {
            return this._amount_foreign_confirm ? this._amount_foreign_confirm.toLocaleString('en') : '';
        }

        set amount_foreign_confirm(value) {
            this._amount_foreign_confirm = parseNumberString(value);
        }

        get canReject () {
            return this.status == 0;
        }

        reject = () => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/firm_warranty_confirms/${this.id}/rejectCost`,
                success: function(response) {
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
                cost_name: this.cost_name,
                english_name: this.english_name,
                amount: this._amount || 0,
                amount_confirm: this._amount_confirm || 0,
                amount_foreign: this._amount_foreign || 0,
                amount_foreign_confirm: this._amount_foreign_confirm || 0,
                note: this.note
            }
        }



    }
</script>
