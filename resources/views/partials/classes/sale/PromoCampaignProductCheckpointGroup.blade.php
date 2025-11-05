<script>
    class PromoCampaignProductCheckpointGroup {
        constructor(object, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get options() {
            return this._options || [];
        }

        set options(value) {
            this._options = (value || []).map(val => new PromoCampaignProductCheckpointGroupOption(val, this));
        }

        addOption(option) {
            if (!this._options) this._options = [];
            this._options.push(new PromoCampaignProductCheckpointGroupOption(option, this));
        }

        removeOption(index) {
            this._options.splice(index, 1);
        }

        checkExist(product_id) {
            return this.options.find(val => val.product_id == product_id);
        }

        get submit_data() {
            return {
                options: this.options.map(val => val.submit_data)
            }
        }
    }
</script>
