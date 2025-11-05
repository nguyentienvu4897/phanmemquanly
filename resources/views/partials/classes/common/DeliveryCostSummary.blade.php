@include('partials.classes.common.DeliveryContract')
<script>
    class DeliveryCostSummary {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.active) this.active = 0;

            if (this.quotations.length) {
                this.quotations[0].payloads.forEach((p, ip) => {
                    if (p._approve_extra_price == null) p._approve_extra_price = this.getMinExtraPrice(ip);
                    p.roads.forEach((r, ir) => {
                        if (r._approve_cost == null) r._approve_cost = this.getMinCost(ip, ir);
                    })
                })
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get quotations() {
            return this._quotations || [];
        }

        set quotations(value) {
            this._quotations = (value || []).map(val => new DeliveryContract(val, this));

        }

        get base_quotation() {
            return this._base_quotation;
        }

        set base_quotation(value) {
            this._base_quotation = value;
            this.base = new DeliveryContract(value, this);
        }

        addQuotation() {
            if (!this._quotations) this._quotations = [];
            this._quotations.push(new DeliveryContract(this.base_quotation, this));
            this.active = this._quotations.length - 1;
        }

        removeQuotation(index) {
            this._quotations.splice(index, 1);
            this.active = this._quotations.length - 1;
        }

        get submit_data() {
            return {
                note: this.note,
                delivery_quotation_id: (this.base_quotation || {}).id,
                quotation_deleted_ids: this.quotation_deleted_ids
                // quotations: this.quotations.map(val => val.submit_data),
            }
        }

        get roads() {
            if (this.quotations[0].vehicles[0] && this.quotations[0].vehicles[0].payloads && this.quotations[0].vehicles[0].payloads[0]) return this.quotations[0].vehicles[0].payloads[0].roads;
            return [];
        }

        get approve_data() {
            return {
                approver_comment: this.approver_comment,
                vehicles: this.quotations[0].vehicles.map(val => val.approve_data),
                // roads: this.roads.map(val => ({
                //     road_id: val.road_id,
                //     km: val.km
                // })),
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        getMinExtraPrice(index) {
            let min = Infinity;
            this.quotations.forEach(q => {
                if (q.payloads[index]._extra_price < min) min = q.payloads[index]._extra_price;
            })
            return min;
        }

        getMinCost(payload_index, road_index) {
            let min = Infinity;


            this.quotations.forEach(q => {

                if(!q.payloads[payload_index].roads[road_index]) {
                } else {
                    if (q.payloads[payload_index].roads[road_index]._cost < min) min = q.payloads[payload_index].roads[road_index]._cost;
                }
            })
            return min;
        }
    }
</script>
