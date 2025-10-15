
<template>
    <div>
        <v-stepper v-model="e1" class="mb-4 gameSteppersSection">
        <v-stepper-header>
            <template v-for="(item, index) in steps">

                <v-stepper-step
                    :complete="currentStep > index"
                    :key="`${index}-step`"
                    :step="index+1"
                    editable
                    color='stepperColor'
                    >
                    {{item}}
                </v-stepper-step>
            </template>
        </v-stepper-header>
        <v-stepper-items>
            <v-stepper-content
                v-for="(item, index) in steps"
                :key="`${index}-content`"
                :step="index+1"
                >

                <v-card v-if="index==0" flat>
                    <v-card-text class="pa-0">
                        <v-container grid-list-xl text-xs-center class="py-0">
                            <v-layout row wrap class="single-settings">
                                <v-flex xs12 class="block">
                                    <v-card flat>
                                        <v-layout row wrap mt-4 >
                                            <v-flex lg6>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Display Event From Last:</v-card-text>
                                                `<v-text-field
                                                    placeholder="Type Here"
                                                    suffix="orders"
                                                    v-model="form.eventFromLastValue"
                                                    color="ideaCore"
                                                    type="number"
                                                    class="fsb-textfield"
                                                    outline
                                                    >
                                                </v-text-field>
                                            </v-flex>

                                            <v-flex lg6>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Notification Duration</v-card-text>
                                                <v-select
                                                    :items="selectFields.notificDuration"
                                                    item-value="value"
                                                    item-text="name"
                                                    v-model="form.notDurationValue"
                                                    color="ideaCore"
                                                    class="fsb-textfield"
                                                    outline
                                                    ></v-select>
                                            </v-flex>

                                            <v-flex lg6>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Max Notification / Page</v-card-text>
                                                <v-text-field
                                                    placeholder="Type Here"
                                                     v-model="form.maxNotificationVal"
                                                    color="ideaCore"
                                                    type="number"
                                                    class="fsb-textfield"
                                                    outline
                                                    >
                                                </v-text-field>
                                            </v-flex>
                                            <v-flex lg6>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">First Notification Delay</v-card-text>
                                                <v-text-field
                                                    placeholder="Type Here"
                                                    v-model="form.firstNotificationDelayVal"
                                                    color="ideaCore"
                                                    type="number"
                                                    class="fsb-textfield"
                                                    outline
                                                    >
                                                </v-text-field>
                                            </v-flex>
                                        </v-layout>
                                    </v-card>
                                </v-flex>
                            </v-layout>
                        </v-container>
                    </v-card-text>
                </v-card>



                <v-card v-if="index==1" flat>
                    <v-card-text class="pa-0">
                        <v-container grid-list-xl text-xs-center class="py-0">
                            <v-layout row wrap class="single-settings">
                                <v-flex xs12 class="block">
                                    <v-card flat>
                                        <v-layout row wrap mt-4 >
                                            <v-flex lg44 pt-0 pb-0>
                                                <v-checkbox color="sideBar"
                                                            label="Show Notification on mobile deveices."
                                                            v-model="form.mobileEnableVal">
                                                </v-checkbox>
                                            </v-flex>
                                            <v-flex lg4 pt-0 pb-0>
                                                <v-checkbox color="sideBar"
                                                            label="Repeat old notification when no new ones are available."
                                                            v-model="form.repeatNotificaon">
                                                </v-checkbox>
                                            </v-flex>

                                            <v-flex lg4 pt-0 pb-0>
                                                <v-checkbox color="sideBar"
                                                            label="Show the close button on notification(allow dismissal)."
                                                            v-model="form.showCloseButton">
                                                </v-checkbox>
                                            </v-flex>

                                            <v-flex lg6 pt-0 pb-0>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Desktop/Tablet Position:</v-card-text>
                                                <v-select
                                                    :items="selectFields.posDeskTab"
                                                    item-value="value"
                                                    item-text="name"
                                                    placeholder="Select an Option"
                                                    v-model="form.posDeskTabVal"
                                                    color="ideaCore"
                                                    class="fsb-textfield"
                                                    outline
                                                    ></v-select>

                                            </v-flex>
                                            <v-flex lg6 pt-0 pb-0>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Desktop/Tables Animation</v-card-text>
                                                <v-select
                                                    :items="selectFields.animiDeskTab"
                                                    item-value="value"
                                                    item-text="name"
                                                    placeholder="Select an Option"
                                                    v-model="form.animiDeskTabVal"
                                                    color="ideaCore"
                                                    class="fsb-textfield"
                                                    outline
                                                    ></v-select>
                                            </v-flex>
                                            <v-flex lg6 pt-0 pb-0>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Mobile Position</v-card-text>
                                                <v-select
                                                    :items="selectFields.posMobile"
                                                    item-value="value"
                                                    item-text="name"
                                                    placeholder="Select an Option"
                                                    v-model="form.posMobileVal"
                                                    color="ideaCore"
                                                    class="fsb-textfield"
                                                    outline
                                                    ></v-select>
                                            </v-flex>
                                            <v-flex lg6 pt-0 pb-0>
                                                <v-card-text class="inner-sub-heading pa-0 pb-1">Mobile Animation</v-card-text>
                                                <v-select
                                                    :items="selectFields.animiMobile"
                                                    item-value="value"
                                                    item-text="name"
                                                    placeholder="Select an Option"
                                                    v-model="form.animiMobileVal"
                                                    color="ideaCore"
                                                    class="fsb-textfield"
                                                    outline
                                                    ></v-select>
                                            </v-flex>
                                        </v-layout>
                                    </v-card>
                                </v-flex>
                            </v-layout>
                        </v-container>
                    </v-card-text>
                </v-card>
            </v-stepper-content>

            <div class="saveSettings">
                <v-layout row wrap>
                    <v-flex>
                        <v-snackbar v-model="this.snackbar">
                            {{ this.message }}
                            <v-btn
                                color="ideaCore"
                                @click="this.snackbar = false">
                                Close
                            </v-btn>
                        </v-snackbar>
                        <v-btn flat color="ideaCore" dark @click="save">Save</v-btn>
                    </v-flex>
                </v-layout>
            </div>

        </v-stepper-items>
        
    </v-stepper>
    </div>
</template>
<script>

    import Form from '../core/Form.js';

    export default {

        data() {
            self = this;

            return {

                e1: 0,
                date: new Date().toISOString().substr(0, 10),
                date1: new Date().toISOString().substr(0, 10),
                steps: ['Time Configuration', 'Trigger & Placement'],
                menu1: false,
                menu2: false,
                snackbar: false,
                currentStep: 1,
                message: '',
                selectFields: {
                    notificDuration: [
                        {name: '10 Sec', value: '10'},
                        {name: '20 Sec', value: '20'},
                        {name: '30 Sec', value: '30'},
                        {name: '40 Sec', value: '40'},
                        {name: '50 Sec', value: '50'},
                        {name: '1 min', value: '60'},
                        {name: '2 min', value: '120'},
                        {name: '3 min', value: '160'},
                    ],
                    posDeskTab: [
                        {name: 'Bottom Left', value: 'left'},
                        {name: 'Bottom Right', value: 'right'},
                    ],

                    animiDeskTab: [
                        {name: 'Blind', value: 'blind'},
                        {name: 'Bounce', value: 'bounce'},
                        {name: 'Clip', value: 'clip'},
                        {name: 'Drop', value: 'drop'},
                        {name: 'Explode', value: 'explode'},
                        {name: 'Fade', value: 'fade'},
                        {name: 'Fold', value: 'fold'},
                        {name: 'Highlight', value: 'highlight'},
                        {name: 'Puff', value: 'puff'},
                        {name: 'Pulsate', value: 'pulsate'},
                        {name: 'Scale', value: 'scale'},
                        {name: 'Shake', value: 'shake'},
                        {name: 'Size', value: 'size'},
                        {name: 'Slide', value: 'slide'},
                        {name: 'Transfer', value: 'transfer'},
                        //{name: 'Flash', value: 'bm-flash'},

                    ],

                    posMobile: [

                        {name: 'Bottom Left', value: 'left'},
                        {name: 'Bottom Right', value: 'right'},

                    ],
                    animiMobile: [

                        {name: 'Blind', value: 'blind'},
                        {name: 'Bounce', value: 'bounce'},
                        {name: 'Clip', value: 'clip'},
                        {name: 'Drop', value: 'drop'},
                        {name: 'Explode', value: 'explode'},
                        {name: 'Fade', value: 'fade'},
                        {name: 'Fold', value: 'fold'},
                        {name: 'Highlight', value: 'highlight'},
                        {name: 'Puff', value: 'puff'},
                        {name: 'Pulsate', value: 'pulsate'},
                        {name: 'Scale', value: 'scale'},
                        {name: 'Shake', value: 'shake'},
                        {name: 'Size', value: 'size'},
                        {name: 'Slide', value: 'slide'},
                        {name: 'Transfer', value: 'transfer'},
                    ],

                },
                form: new Form({

                    //notiDurationFormate: 'number Sec , number min',

                    id: '',
                    startDate: '',
                    endDate: '',
                    eventFromLastValue: '6',
                    notDurationValue: '30 sec',
                    maxNotificationVal: '10',
                    firstNotificationDelayVal: '40',
                    mobileEnableVal: false,
                    repeatNotificaon: false,
                    showCloseButton: false,
                    posDeskTabVal: 'left',
                    animiDeskTabVal: 'Shake',
                    animiMobileVal: 'Shake',
                    posMobileVal: 'left'


                }),
            }

        },
        methods: {
            loadTimeSetting() {
                self = this;

                //  get all Data

                axios.get('timeConfiguration').then(function (response) {
                    if (response.data !== 'success') {
                        var res = JSON.parse(response.data);
                        self.form = res;
                    } else {


                    }
                });
            },
            save() {

                axios({
                    method: 'post',
                    url: 'time-sett/save',
                    data: this.form,
                }).then(function (resp) {
                    if (resp.status == 'success') {
                        self.snackbar = true;
                        self.message = resp.data.message;
                        setTimeout(function () {
                            self.snackbar = false;
                        }, 3000);
                    } else {
                        self.snackbar = true;
                        self.message = resp.data.message;
                        setTimeout(function () {
                            self.snackbar = false;
                        }, 3000);
                    }
                })
                    .catch(function (response) {
                        //handle error
                        console.log(response);
                    });
            }
        },
        created() {
            // show all bars in dashboard
            self = this;
            self.loadTimeSetting();
        },
        mounted() {
        },
        watch: {
        },

    }
</script>