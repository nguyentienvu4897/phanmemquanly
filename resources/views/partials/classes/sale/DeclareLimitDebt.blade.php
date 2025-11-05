<script>
    let canPermissionEdit = @json(auth()->user()->can('Quản lý khai báo hạn mức công nợ khách hàng'));
    class DeclareLimitDebt extends BaseClass {

        before(form) {

        }

        after(form) {

        }

        get canEdit () {
            return canPermissionEdit && this.company_id == DEFAULT_USER.company_id;
        }

        set company_name (value) {
            this._company_name = value;
        }

        get company_name () {
            return this._company_name ? this._company_name : this.company.name;
        }

        set limit_debt_export(value) {
            this._limit_debt_export = value ? parseNumberString(value) : '';
        }

        get limit_debt_export() {
            return this._limit_debt_export ? roundNumber(this._limit_debt_export).toLocaleString('en') : 0;
        }


        set limit_debt_interest(value) {
            this._limit_debt_interest = value ? parseNumberString(value) : '';
        }

        get limit_debt_interest() {
            return this._limit_debt_interest ? roundNumber(this._limit_debt_interest).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                id: this.id,
                company_id: this.company_id,
                type_calculate_interest: this.type_calculate_interest,
                limit_debt_interest: this._limit_debt_interest,
                limit_debt_export: this._limit_debt_export
            }
        }
    }
</script>
