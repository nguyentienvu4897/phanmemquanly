<script>
    class InlandOrderNotification2 {
        constructor(notification) {
        	this.no_set = ['expired_date'];
            if (notification) {
                for (let key in notification) {
                    if (!this.no_set.includes(key)) this[key] = notification[key];
                }
                this._expired_date = notification.expired_date;
                this.need_notification = !!notification.need_notification;
            }
        }

        get expired_date() {
            if (!this._expired_date) return '';
            return moment(this._expired_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expired_date(value) {
            if (!value) return this._expired_date = null;
            this._expired_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                details: this.details,
                expired_date: this._expired_date,
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id,
                need_notification: this.need_notification,
            }
        }
    }
</script>
