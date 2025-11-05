<script>
    class TargetDevelopProduct extends BaseClass {
        before (form) {
            this._details = [];
        }

        after (form) {

        }

        get search () {
            return {
                manufacture_id: this.manufacture_id
            }
        }

        set details (value) {
            this._details = (value || []).map(val => new TargetDevelopProductDetail(val, this));
        }

        get details () {
            return this._details || [];
        }

        addDetail (value) {
            this._details.push(new TargetDevelopProductDetail(value, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        changeForm () {
            this.details = [];
            let self = this;
            sendRequest({
                type: 'GET',
                url: "{{ route('targetDevelopProduct.getDataForManufacture') }}",
                data: {
                    manufacture_id: this.manufacture_id,
                },
                success: function(response) {
                    if (response.success) {
                        console.log(response.data);
                        self._details = (response.data || []).map(val => new TargetDevelopProductDetail(val, self));
                        console.log(self._details);
                        self.scope.$applyAsync();
                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, self.scope);
        }

        get submit_data() {
            return {
                year: this.year,
                manufacture_id: this.manufacture_id,
                details: JSON.stringify(this.details.map(val => val.submit_data)),
            }
        }
    }
</script>
