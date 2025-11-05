<script>
    class ComboCampaignCheckpointGroup {
        constructor(object, parent) {
			this.no_set = ['products', 'rowspans'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get rowspans() {
            let rowspans = 1
            for(let i = 0; i < this.options.length; i++) {
                rowspans += this.options[i].rowspans
            }
            return rowspans
        }

        get products() {
            let result = [];
            for(let i = 0; i < this.options.length; i++) {
                result = result.concat(this.options[i].products);
            }
            return result;
        }

        get options() {
            return this._options || [];
        }

        set options(value) {
            this._options = (value || []).map(val => new ComboCampaignCheckpointGroupOption(val, this));
        }

        addOption(option) {
            if (!this._options) this._options = [];
            this._options.push(new ComboCampaignCheckpointGroupOption(option, this));
        }

        removeOption(index) {
            this._options.splice(index, 1);
        }

        get submit_data() {
            return {
                options: this.options.map(val => val.submit_data)
            }
        }
    }
</script>
