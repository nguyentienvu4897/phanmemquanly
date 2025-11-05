<script>
    class HandoverAcceptanceRecordProductSerial extends BaseChildClass {
        before(form) {
          this.no_set = ['row', 'root_guarantee_day']
        }
        after(form) {
        }

        get serial() {
          return this._serial;
        }

        set serial(value) {
          this._serial = value;
        }

        get guarantee_day() {
          return Number(this._guarantee_day);
        }

        set guarantee_day(value) {
          this._guarantee_day = value;
        }

        get handover_date() {
          return this._handover_date;
        }

        set handover_date(value) {
          this._handover_date = value;
        }

        get guarantee_date_expired() {
          if(this.handover_date && (this.guarantee_day || this.guarantee_day == 0)) {
            let date = new Date(this.handover_date);

            let newDate = addDays(date, this.guarantee_day);
            return newDate;
          }
          return null;
        }

        get root_guarantee_day() {
          return this.parent.guarantee_num_of_day;
        }

        set guarantee_date_expired(value) {
          this._guarantee_date_expired = value;
        }

        get note() {
          return this._note;
        }

        set note(value) {
          this._note = value;
        }

        // autoFillFollowHandoverDateFirst = (index) => {
        //     let self = this;
        //     if (index == 0) {
        //         self.parent.serials.forEach(function (product) {
        //         })
        //     }
        // }

        updateHandoverDate() {
            if(this.parent.required_serial) {
                let serials = this.parent.serials;
                serials.forEach((serial) => {
                    serial['handover_date'] = this.handover_date;
                });
            } else {
            }
            // this.parent.serials = serials;
        }

        get submit_data() {
            return {
                serial: this.serial,
                handover_date: this.handover_date,
                guarantee_day: this.guarantee_day,
                root_guarantee_day: this.root_guarantee_day,
                guarantee_date_expired: this.guarantee_date_expired ? moment(this.guarantee_date_expired).format("YYYY-MM-DD") : null,
                note: this.note
            }
        }
    }
</script>
