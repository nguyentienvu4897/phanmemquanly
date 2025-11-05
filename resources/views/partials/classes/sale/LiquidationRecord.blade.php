<script>
    class LiquidationRecord extends BaseClass {
        before() {
            this.set_on_contract = [
                'contract_code',
                'customer_id', 'customer_type', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'delivery_place', 'customer_short_name', 'identity_card_number',
                'payed_cost', 'total_amount_processed', 'total_amount_paid', 'employee_name', 'department_name'
            ];
            this.number = ['amount_purchaser_fine', 'amount_seller_fine'];
            this.no_set = ['amount_left_to_pay'];
            this.print_templates = @json($templates);
            this.print_template_id = '';

        }

        get contractable() {
            return this._contractable;
        }

        set contractable(value) {
            this._contractable = value || {};
            this.set_on_contract.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get amount_left_to_pay() {
            return (this.total_amount_processed || 0) - (this.total_amount_paid || 0) + (this._amount_purchaser_fine || 0) - (this._amount_seller_fine || 0);
        }

        get print_template_id() {
            return this._print_template_id;
        }

        set print_template_id(value) {
            if (value == this._print_template_id) return this._print_template_id = value;
            let tmp = this._print_template_id;
            this._print_template_id = value;
            if (!value) return;
            if (!this.print_template) {
                this.setTemplate();
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn thay đổi mẫu in, thông tin mẫu in sẽ bị thay đổi!",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        self.setTemplate();
                    } else {
                        self._print_template_id = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                        }
                    }
                })
            }
        }

        setTemplate() {
            this.print_template = (this.print_templates.find(val => val.id == this.print_template_id) || {}).template;
            if (this.scope) this.scope.$applyAsync();
        }

        get submit_data() {
            return {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contract_code: this.contractable?.code || this.contract_code,
                note: this.note,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                identity_card_number: this.identity_card_number,
                customer_address: this.customer_address,
                customer_mobile: this.customer_mobile,
                employee_name: this.employee_name,
                department_name: this.department_name,
                payed_cost: this.payed_cost || 0,
                total_amount_processed: this.total_amount_processed || 0,
                total_amount_paid: this.total_amount_paid || 0,
                amount_purchaser_fine: this._amount_purchaser_fine || 0,
                amount_seller_fine: this._amount_seller_fine || 0,
                amount_left_to_pay: this.amount_left_to_pay,
                print_template_id: this.print_template_id,
                print_template: this.print_template
            }
        }
    }
</script>
