
<script>
    class AdditionAccountingRequest extends BaseClass {

		before(form) {
            this._details = [];
            this.type_money_id = 1;
            
		}

		after(form) {

        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set created_by_name(value) {
            this._created_by_name = value;
        }

        get created_by_name() {
            return this._created_by_name || DEFAULT_USER.fullname;
        }

        set department_name(value) {
            this._department_name = value;
        }

        get department_name() {
            return this._department_name || DEFAULT_USER.department_name;
        }

        set money (value) {
            this._money = value ? parseNumberString(value) : 0;
        }

        get money() {
            return this._money ? roundNumber(this._money).toLocaleString('en') : 0;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set details (value) {
            this._details = (value || []).map(val => new AdditionAccountingRequestDetail(val, this))
        }

        get details () {
            return this._details || []
        }

        addDetail (value) {
            this.details.push(new AdditionAccountingRequestDetail(value, this))
        }

        removeDetail (index) {
            this._details.splice(index, 1)
        }

        set type_money_id(value) {
            this._type_money_id = value;
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            this._exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
            this._currency_name = TYPE_MONEYS[objectIndex].name;
        }

        get type_money_id() {
            return this._type_money_id;
        }


        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate, 0).toLocaleString('en') : 0;
        }

        set currency_name(value) {
            this._currency_name = value;
        }

        get currency_name() {
            return this._currency_name ? this._currency_name : 'VNĐ';
        }

        get submit_data() {
            return {
                object_type: this.object_type,
                firm_warranty_confirm_id: this.firm_warranty_confirm_id,
                firm_warranty_confirm_code: this.firm_warranty_confirm_code,
                customer_id: this.customer_id,
                supplier_id: this.supplier_id,
                employee_id: this.employee_id,
                note: this.note,
                money: this._money || 0,
                type: this.type,
                inventory_discrepancy_handling_import_id: this.inventory_discrepancy_handling_import_id,
                inventory_discrepancy_handling_import_code: this.inventory_discrepancy_handling_import_code,
                currency: this.currency,
                type_money_id: this.type_money_id,
                exchange_rate: this.exchange_rate,
                details: this.details.map(val => val.submit_data)
            }
        }
    }
</script>
