<script>
    class PromoCampaignProductCheckpoint {
        constructor(object, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (!this.unit_id) this.unit_id = this.parent.units[0].unit_id;
            }
        }

        get qty() {
            return this._qty || 0;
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
            this._groups = (value || []).map(val => new PromoCampaignProductCheckpointGroup(val, this));
        }

        addGroup() {
            if (!this._groups) this._groups = [];
            this._groups.push(new PromoCampaignProductCheckpointGroup({}, this));
        }

        removeGroup(index) {
            this._groups.splice(index, 1);
        }

        get submit_data() {
            return {
                qty: this.qty,
                unit_id: this.unit_id,
                groups: this.groups.map(val => val.submit_data)
            }
        }
    }
</script>
