<script>
    class ComboCampaignCheckpoint {
        constructor(object, parent) {
        	this.no_set = ['products', 'rowspans'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        get rowspans() {
            let rowspans = 2
            for(let i = 0; i < this.groups.length; i++) {
                rowspans += this.groups[i].rowspans
            }
            return rowspans
        }

        get products() {
            let result = [];
            for(let i = 0; i < this.groups.length; i++) {
                result = result.concat(this.groups[i].products);
            }
            return result;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get groups() {
            return this._groups || [];
        }

        set groups(value) {
            this._groups = (value || []).map(val => new ComboCampaignCheckpointGroup(val, this));
        }

        addGroup() {
            if (!this._groups) this._groups = [];
            this._groups.push(new ComboCampaignCheckpointGroup({}, this));
        }

        addNewGroup() {
            if (!this._groups) {
                this._groups = [];
                const groupObj = new ComboCampaignCheckpointGroup({}, this);
                groupObj.addOption();
                this._groups.push(groupObj);
            } else {
                this._groups[0].addOption()
            }
        }

        removeGroup(index) {
            this._groups.splice(index, 1);
        }

        get submit_data() {
            return {
                qty: this.qty,
                groups: this.groups.map(val => val.submit_data)
            }
        }
    }
</script>
