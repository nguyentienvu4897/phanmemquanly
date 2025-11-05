<script>
    class PromoCampaignProduct {
        constructor(object, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get checkpoints() {
            return this._checkpoints || [];
        }

        set checkpoints(value) {
            this._checkpoints = (value || []).map(val => new PromoCampaignProductCheckpoint(val, this));
        }

        addCheckpoint() {
            if (!this._checkpoints) this._checkpoints = [];
            this._checkpoints.push(new PromoCampaignProductCheckpoint({}, this));
        }

        removeCheckpoint(index) {
            this._checkpoints.splice(index, 1);
        }

        get rowspan() {
            return this.checkpoints.length + 2;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                checkpoints: this.checkpoints.map(val => val.submit_data)
            }
        }
    }
</script>
