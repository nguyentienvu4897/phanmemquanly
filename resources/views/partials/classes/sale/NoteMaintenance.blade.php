<script>
    class NoteMaintenance extends BaseClass {

        get key_name() {
            return this._key_name;
        }

        set key_name(value) {
            this._key_name = (value || '').toUpperCase();
        }

        get submit_data() {

            return {
                name: this.name,
                key_name: this._key_name,
                description: this.description,
            }
        }
    }
</script>
