<script>
    class RevenueCollectionCategory extends BaseClass
    {
        before(form) {
            this.no_set = [];
            this.parents = @json(\App\Model\Order\RevenueCollectionCategory::getForSelect());
        }

        after(form) {
        }

        set account_number(value) {
            this._account_number = value ?? ''
        }

        get account_number() {
            return this._account_number
        }

        chooseParent(item) {
            if (item) {
                this._account_number = this.parents.find(val=> val.id == item).account_number;
            }
        }

        get submit_data() {
            return {
                id: this.id,
                type_name: this.type_name,
                account_number: this.account_number,
                subsection_code: this.subsection_code,
                parent_id: this.parent_id,
            }
        }
    }
</script>
