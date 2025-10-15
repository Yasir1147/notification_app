
<template>
    <v-alert :value="true" color="info" dismissible v-model="show">
        <div class="integrity-wrap">
            <div class="spinner float-left">
                <v-progress-circular :size="35" indeterminate color="amber" class="integrity-progress"></v-progress-circular>
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <v-flex xs10 sm10 md10 lg10>
                <span class="font-weight-light title float-left float-sm-none">Integrity Check:</span>
                <span class="integrity-status subheading ml-2 float-left float-sm-none amber--text text--lighten-2">{{status}}</span>
            </v-flex>
        </div>
    </v-alert>
    <!--1DEA App Hook start-->
    <!--1DEA App Hook end-->
</template>


<svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
</svg>



<script>
    import HookIntegrity from "../slugs/HookIntegrity";

    export default {
        name: 'integrity',
        data() {
            return {
                show: false,
                status: 'Checking App Inegrity ...',
            }
        },
        mounted(){
            var self = this;
            var integrity = new HookIntegrity();
            integrity.check(function(response){
                if (response.integrity == null) {
                    self.status = 'Error while checking app integrity.';
                } else if (response.integrity == false) {
                    self.status = 'Performing app integrity checks ...';
                    integrity.fix(function(){
                        self.status = 'All done !';
                        self.done();
                    });
                } else {
                    self.status = 'All done !';
                    self.done();
                }
            });
        },
        methods: {
            done(){
                $('.integrity-progress').fadeOut(200).end().delay(400).find('.integrity-wrap .checkmark').fadeIn('fast', function(){
                    $('.integrity-wrap .checkmark__circle').addClass('circle_start');
                    $('.integrity-wrap .checkmark').addClass('checkmark_start');
                    $('.integrity-wrap .checkmark__check').addClass('check_start');
                    
                });
            }
        }
    }
</script>