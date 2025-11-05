<script>
    class InlandProductAllocationProductRequest {
        constructor(obj, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get allocated() {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.allocate_qty);
            }, 0)
        }

        get remain_qty() {
            let allocated = this.parent.requests.reduce((acc, cur) => {
                if (cur != this) acc += Number(cur.allocated || 0);
                return acc;
            }, 0);
            return this.parent.qty - allocated;
        }

        set customers(value) {
            this._customers = (value || []).map(val => new InlandProductAllocationProductRequestDetail(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get is_complete() {
            return !this.customers.find(val => !val.is_complete);
        }

        get can_submit() {
            return !this.customers.find(val => !val.is_complete && !val.allocated_complete);
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                customers: this.customers.map(val => val.submit_data),
                request_id: this.id,
            }
        }
    }
</script>
