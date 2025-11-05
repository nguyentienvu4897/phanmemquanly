<script>
    class DeliveryTripAccounting extends BaseClassWithFile {
        before() {
            this.no_set = []
            this.items = [];
            this.config = @json(App\Model\Common\Company::find(Auth::user()->info->company_id));
        }

        get activities() {
            return this._activities || [];
        }

        set activities(value) {
            this._activities = (value || []).map(val => new DeliveryTripAccountingActivity(val, this));
        }

        get delivery_tax_included() {
            return this.road && this.road.is_tanphat ? false : this._delivery_tax_included;
        }

        set delivery_tax_included(value) {
            this._delivery_tax_included = !!value;
        }

        get sum_transition_cost() {
            return this.activities.reduce((acc, cur) => {
                return acc + cur._total_cost_transition;
            }, 0)
        }

        set km_approved(value) {
            value = Number(value);
            this._km_approved = value;

        }

        get km_approved() {
            return this._km_approved ?? 0;
        }

        // get cost_need_allocation() {
        //     if (this.mode == 'show') return this._cost_need_allocation;
        //     return this._total_cost_transition;
        // }
        //
        // set cost_need_allocation(value) {
        //     this._cost_need_allocation = Number(value);
        // }
        //
        // get total_cost_transition() {
        //     return this._total_cost_transition ? this._total_cost_transition.toLocaleString('en') : 0;
        // }
        //
        // set total_cost_transition(value) {
        //     value = parseNumberString(value);
        //     this._total_cost_transition = value;
        //     this.activities.forEach(val => {
        //         val.total_cost_transition = roundNumber(this.cost_need_allocation / this.activities.length, 2);
        //     })
        //     let delivery_recipe = 0;
        //     if(this.is_two_way) {
        //         delivery_recipe = (this.road_cost * 2) + this._price_additional;
        //     } else {
        //         delivery_recipe = (this.road_cost) + this._price_additional;
        //     }
        //
        //     if(this._total_cost_transition > delivery_recipe) {
        //         this._total_cost_transition = delivery_recipe;
        //     }
        // }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                activities: this.activities.map(val => val.submit_data),
                delivery_tax_included: this.delivery_tax_included ? 1 : 0,
                delivery_trip_id: this.delivery_trip_id,
                note: this.note,
                is_sent: this.is_sent,
                sender_id: this.sender_id,
                sent_note: this.sent_note,
                km_approved: this.km_approved,
                type_delivery: this.type,
            }
        }
    }
</script>
