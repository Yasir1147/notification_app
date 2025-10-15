<template>
    <div>
        <v-container grid-list-md class="main-landing-bar">
            <v-layout justify-center  row wrap mb-12 name="slide-fade" class="" id="preview-pane">
                <v-flex xs4>
                    <v-card  class="white--text">
                        <v-layout  justify-end >
                            <v-icon  class="close_icon">close</v-icon>
                        </v-layout>
                        <v-layout row>
                            <v-flex xs4 pa-0>
                                <v-img
                                        :src="product.img"
                                        cover
                                ></v-img>
                            </v-flex>
                            <v-flex xs8  v-bind:style="{background:(settings.customizePopupBackgroundColorValue == true ? settings.popupBackgroundColorValue.hex:'#186737')}">
                                <v-card-title primary-title>
                                    <div id="output"  v-bind:style="{ color: (settings.customizeTextColorValue !== false ? settings.textColorValue.hex : '#ffffff')}">{{settings.selesPopupData}}</div>
                                </v-card-title>
                                <v-card-actions class="timPos">
                                    <span  v-bind:style="{color:(settings.customizetimeStampColorValue !== false ?settings.timeStampColorValue.hex:'#000000')}"> {{settings.timeAgo}}</span>
                                </v-card-actions>
                            </v-flex>
                        </v-layout>
                    </v-card>
                </v-flex>
            </v-layout>
            <v-stepper v-model="currentStep" complete v-if="showForm" class="mb-4">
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
                        <v-divider
                                v-if="index !== steps"
                                :key="index"
                        ></v-divider>
                    </template>
                </v-stepper-header>

                <v-stepper-items>
                    <v-stepper-content
                            v-for="(item, index) in steps"
                            :key="`${index}-content`"
                            :step="index+1"
                    >   <!--general settings-->
                        <v-card v-if="index==0" flat>
                            <v-card-text class="pa-0">
                                <v-container grid-list-xl text-xs-center class="py-0">
                                    <v-layout row wrap class="single-settings">
                                        <v-flex xs12 class="block">
                                            <v-card flat>
                                                <v-layout row wrap>
                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.productName"
                                                                hint="e.g. Oh Canada Tshirt"
                                                                required
                                                                persistent-hint
                                                                v-model="settings.productNameValue"
                                                                outline
                                                                name="[TITLE]"
                                                                @input="replaceTxtAreaVal"
                                                        ></v-text-field>
                                                    </v-flex>

                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.cityName"
                                                                hint="e.g. Vancouver"
                                                                required
                                                                v-model="settings.cityNameVal"
                                                                persistent-hint
                                                                outline
                                                                name="[CITY]"
                                                                @input="replaceTxtAreaVal"
                                                        ></v-text-field>

                                                    </v-flex>

                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.pro_state"
                                                                hint="e.g. Britsh Columbia"
                                                                v-model="settings.provienceValue"
                                                                name="[PROVINCE]"
                                                                @input="replaceTxtAreaVal"
                                                                persistent-hint

                                                                outline
                                                        ></v-text-field>
                                                    </v-flex>

                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.countryName"
                                                                hint="e.g. Canada"
                                                                v-model="settings.countryValue"
                                                                name="[COUNTRY]"
                                                                @input="replaceTxtAreaVal"
                                                                persistent-hint
                                                                outline
                                                        ></v-text-field>
                                                    </v-flex>

                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.productPageUrl"
                                                                hint="http://"
                                                                persistent-hint
                                                                name="[TITLE-WITH-LINK]"
                                                                v-model="settings.productUrl"
                                                                @input="replaceTxtAreaVal"
                                                                outline
                                                        ></v-text-field>

                                                    </v-flex>

                                                    <v-flex xs12 sm6>
                                                        <v-text-field
                                                                :label="configuration.imageUrl"
                                                                hint="http://"
                                                                v-model="settings.imageUrl"
                                                                @input="changeImgUrl"
                                                                persistent-hint
                                                                outline>
                                                        </v-text-field>
                                                    </v-flex>
                                                    <v-flex xs12>
                                                        <v-textarea
                                                                outline
                                                                name="input-7-4"
                                                                :label="configuration.msgArea"
                                                                v-model="settings.msgBoxValue"
                                                                @input="replaceTxtAreaVal"
                                                                hint="Someone from [CITY], [COUNTRY] recently purchased [TITLE-WITH-LINK] [TIME-AGO]"
                                                        >
                                                        </v-textarea>
                                                    </v-flex>

                                                    <template>
                                                        <div>
                                                            <v-btn color="success"
                                                                   value="[CITY]"
                                                                   @click="addTag('[CITY]')"
                                                            >City
                                                            </v-btn>
                                                            <v-btn color="error"
                                                                   value="[PROVINCE]"
                                                                   @click="addTag('[PROVINCE]')"
                                                            >Province</v-btn>
                                                            <v-btn color="warning"
                                                                   value="[COUNTRY]"
                                                                   @click="addTag('[COUNTRY]')"
                                                            >Country</v-btn>
                                                            <v-btn color="info"
                                                                   value="[TITLE]"
                                                                   @click="addTag('[TITLE]')"
                                                            >Title</v-btn>
                                                            <v-btn color="error"
                                                                   value="[TITLE-WITH-LINK]"
                                                                   @click="addTag('[TITLE-WITH-LINK]')"
                                                            >linked title</v-btn>
                                                            <v-btn color="warning"
                                                                   value="[TIME-AGO]"
                                                                   @click="addTag('[TIME-AGO]')"
                                                            >time</v-btn>

                                                        </div>
                                                    </template>
                                                </v-layout>
                                            </v-card>
                                        </v-flex>
                                    </v-layout>
                                </v-container>
                            </v-card-text>
                        </v-card>
                        <!--desktop settings-->
                        <v-card v-if="index==1" flat>

                            <v-card-text class="pa-0">
                                <v-container grid-list-xl text-xs-center>
                                    <v-layout row wrap class="single-settings">

                                        <v-flex xs12 class="block">
                                            <v-layout row wrap>
                                                <v-card  flat>
                                                    <v-container pt-0>
                                                        <v-layout row wrap>
                                                            <v-flex xs12 py-0 pl-0>
                                                                <v-card-text class="inner-sub-heading px-0 pb-0">Popup Styling:</v-card-text>
                                                            </v-flex>
                                                            <v-flex sm4 pa-0 class="pickerWrap">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.popupBackgroundColorPopOpen = !configuration.popupBackgroundColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                >
                                                                    <v-icon class="mr-3"> format_color_fill </v-icon>
                                                                    {{ configuration.popupBackgroundColorLabel }}
                                                                    <div class="color-prev ml-3"
                                                                         v-bind:style="{ backgroundColor: settings.popupBackgroundColorValue.hex }"></div>
                                                                </v-btn>

                                                                <div class="blur-layer"
                                                                     v-show="configuration.popupBackgroundColorPopOpen"
                                                                     v-on:click="configuration.popupBackgroundColorPopOpen = !configuration.popupBackgroundColorPopOpen"></div>
                                                                <color-picker class="color-picker"
                                                                              v-show="configuration.popupBackgroundColorPopOpen"
                                                                              v-model="settings.popupBackgroundColorValue"></color-picker>
                                                            </v-flex>
                                                            <v-flex sm4 pa-0 class="pickerWrap">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.textColorPopup = !configuration.textColorPopup"
                                                                       flat
                                                                       depressed
                                                                >
                                                                    <v-icon class="mr-3">border_color</v-icon>
                                                                    {{configuration.textColorPopupLabel}}
                                                                    <div class="color-prev ml-3"
                                                                         v-bind:style="{ backgroundColor: settings.textColorValue.hex }"></div>
                                                                </v-btn>
                                                                <div class="blur-layer"
                                                                     v-show="configuration.textColorPopup"
                                                                     v-on:click="configuration.textColorPopup = !configuration.textColorPopup"></div>
                                                                <color-picker class="color-picker"
                                                                              v-show="configuration.textColorPopup"
                                                                              v-model="settings.textColorValue">
                                                                </color-picker>
                                                            </v-flex>


                                                            <v-flex sm4 pa-0 class="pickerWrap">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.linkTextColorPopOpen = !configuration.linkTextColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                >
                                                                    <v-icon class="mr-3">border_color</v-icon>
                                                                    {{configuration.linkTextColorLabel}}
                                                                    <div class="color-prev ml-3"
                                                                         v-bind:style="{ backgroundColor: settings.linkTextColorValue.hex }"></div>
                                                                </v-btn>
                                                                <div class="blur-layer"
                                                                     v-show="configuration.linkTextColorPopOpen"
                                                                     v-on:click="configuration.linkTextColorPopOpen = !configuration.linkTextColorPopOpen"></div>
                                                                <color-picker class="color-picker"
                                                                              v-show="configuration.linkTextColorPopOpen"
                                                                              v-model="settings.linkTextColorValue">
                                                                </color-picker>

                                                            </v-flex>
                                                            <v-flex xs12 py-0 pl-0>
                                                                <v-card-text class="inner-sub-heading px-0 pb-0"></v-card-text>
                                                            </v-flex>
                                                            <v-flex sm4 pa-0 class="pickerWrap">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.timeStampColorPopOpen = !configuration.timeStampColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                >
                                                                    <v-icon class="mr-3">format_color_fill</v-icon>
                                                                    {{configuration.timeStampColorLabel}}
                                                                    <div class="color-prev ml-3"
                                                                         v-bind:style="{backgroundColor: settings.timeStampColorValue.hex }"></div>
                                                                </v-btn>
                                                                <div class="blur-layer"
                                                                     v-show="configuration.timeStampColorPopOpen"
                                                                     v-on:click="configuration.timeStampColorPopOpen =!configuration.timeStampColorPopOpen"></div>
                                                                <color-picker class="color-picker"
                                                                              v-show="configuration.timeStampColorPopOpen"
                                                                              v-model="settings.timeStampColorValue"></color-picker>
                                                            </v-flex>
                                                        </v-layout>
                                                    </v-container>
                                                </v-card>
                                            </v-layout>
                                        </v-flex>
                                    </v-layout>
                                </v-container>
                            </v-card-text>
                        </v-card>
                        <v-btn flat v-if  ="(index+1 != steps.length)"  class="fsb-appCta ideaCore white--text center right"
                               @click="nextStep(index+1)"
                        >
                            Continue
                            <v-icon class="ml-2">keyboard_arrow_right</v-icon>
                        </v-btn>
                    </v-stepper-content>
                </v-stepper-items>
            </v-stepper>
            <div class="saveSettings">
                <v-layout row wrap>
                    <v-flex>
                        <v-snackbar
                                v-model="configuration.snackbar"
                        >
                            {{ settings.message }}
                            <v-btn
                                    color="ideaCore"
                                    @click="configuration.snackbar = false">
                                Close
                            </v-btn>
                        </v-snackbar>
                        <v-btn flat color="ideaCore" dark @click="saveClose()" v-if="settings.id">Save And Close</v-btn>
                        <v-btn flat color="ideaCore" dark @click.native="close" v-if="showCloseButton">Close</v-btn>
                        <v-btn flat color="ideaCore" dark @click="save" v-if="settings.id || currentStep === steps.length">Save</v-btn>
                    </v-flex>
                </v-layout>
            </div>
        </v-container>
    </div>
</template>
<script>
    import config from '../config/configuration.json';
    import defaults from '../config/defaults.json';
    import {Chrome} from 'vue-color';
    import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
    import Shopify from "../slugs/Shopify";

    export default {
        components: {

            'ColorPicker': Chrome,
            'font-awesome-icon': FontAwesomeIcon,

        },
        data() {
            self = this;
            return {

                pro_attr_array: ["[CITY]", "[PROVINCE]", "[COUNTRY]", "[TITLE]", "[TITLE-WITH-LINK]", "[TIME-AGO]"],
                product: {'img': '../images/Printed_medium.jpg'},
                dialog: false,
                message: '',
                timeAgo: '2 MINUTES AGO',
                desktopAdvanceSetting: false,
                mobileAdvanceSetting: false,
                steps: ['Content Settings', 'Layout Settings'],
                currentStep: 1,
                configuration: config,
                settings: {
                    id: '',
                    required: 'Required.',
                    counter: 'Max 32 characters'
                },
                showForm: false,
                hideNewBarButton: false,
                saveSettings: [],
                showDataTable: true,
                showCloseButton: true,
            };
        },
        methods: {
            editItem(data) {

                if (data !== '') {
                    self.settings = _.merge(_.clone(defaults),data.details);
                    self.settings.id = data.id;
                    self.showForm = true;
                    self.initPreview();
                }
            },
            replaceTxtAreaVal: function (event) {
                let findVal = false;
                let msg = self.settings.msgBoxValue;
                let html = null;
                for (var i = 0; i < self.pro_attr_array.length; i++) {
                    if (self.settings.msgBoxValue.indexOf(self.pro_attr_array[i]) >= 0) {
                        findVal = true;
                        var re = new RegExp(self.escapeRegex(self.pro_attr_array[i]), "g");
                        if (self.pro_attr_array[i] == "[TITLE-WITH-LINK]") {
                            html = msg;
                            let temp = '<span><a  style="text-decoration:none;color:#F50000 !important"   target="_blank" href="' + self.settings.productUrl + '">' + $("input[name='[TITLE]']").val() + '</a><span>';
                            msg = msg.replace(re, temp);
                        } else if (self.pro_attr_array[i] == "[TIME-AGO]") {
                            self.settings.timeAgo = self.timeAgo;
                            msg = msg.replace(re, "");
                        } else {
                            msg = msg.replace(re, $("input[name='" + self.pro_attr_array[i] + "']").val());
                        }
                    }
                }
                if (html != null) {
                    $('#output').html(msg);
                    self.settings.selesPopupData = msg;
                } else {
                    self.settings.selesPopupData = msg;
                    $('#output').html(msg);
                }
                if (!findVal) {
                    self.settings.selesPopupData = self.settings.msgBoxValue;
                }
            },
            changeImgUrl() {
                self.product.img = self.settings.imageUrl;
            },
            addTag(btnVal) {
                self.settings.msgBoxValue = self.settings.msgBoxValue + " " + btnVal;
                self.replaceTxtAreaVal();
            },
            escapeRegex(value) {
                return value.replace(/[\-\[\]{}()*+?.,\\\^$|#\s]/g, "\\$&");
            },
            saveClose() {
                self = this;
                axios.post('/settings/save', {
                    'details': this.settings
                }).then(function (resp) {
                    if (resp.data.status == 'success') {
                        self.configuration.snackbar = true;
                        self.settings.message = resp.data.message;
                        setTimeout(
                            function () {
                                self.$router.push({path: '/listing'});
                            }, 1000);
                    } else if (resp.data.status == 'error') {

                        self.configuration.snackbar = true;
                        self.settings.message = resp.data.message;

                    }
                }).catch(function (error) {
                });
            },
            // save settings
            save() {
                self = this;
                axios.post('/settings/save', {
                    'details': this.settings
                }).then(function (resp) {
                    if (resp.data.status == 'success'){
                        self.configuration.snackbar = true;
                        self.settings.message = resp.data.message;
                        if (self.settings.id == '') {
                            self.$router.push({path: '/listing'});
                        }
                    } else if (resp.data.status == 'error'){
                        self.configuration.snackbar = true;
                        self.settings.message = resp.data.message;
                    }
                }).catch(function (error) {


                });
            },

            close() {
                self.$router.push({path: '/listing'});
            },

            // new bar created

            create() {
                self.settings = _.clone(defaults);
                self.settings.id = '';
                self.showForm = true;
                self.initPreview();

            },
            /**
             * check until the preview div gets rendered
             * then save the distance from top
             */
            initPreview() {
                var self = this;
                var previewCheck = setInterval(function () {
                    var preview = $('.div-preview');
                    if (preview.length > 0) {

                        clearInterval(previewCheck);
                        self.divPreview = $('.div-preview').offset().top;

                    }
                }, 200);
            },
            nextStep(n) {
                if (n === this.steps.length) {
                    this.currentStep = 1
                } else {
                    this.currentStep = n + 1
                }
            },
            setImageLink() {
                if (self.settings.imageUrl != "") {
                    this.product.img = self.settings.imageUrl;
                }
            },
        },
        created() {
            // show all bars in dashboard

            window.addEventListener('scroll', this.handleScroll);
            this.configuration.snackbar = false;
            var callingAction = this.$route.query.action;
            if (callingAction === 'created') {
                this.create();
            } else if (callingAction === 'edit') {
                var params = JSON.parse(sessionStorage.getItem('params'));
                this.editItem(params);
                this.showCloseButton = false;

            }
            $('#intercom-container .intercom-launcher-frame').css({'bottom': '50px'});
        },
        destroyed() {
            window.removeEventListener('scroll', this.handleScroll);

        },
        computed: {
            advanceSettingToggle: function () {

                var advacneSettingArrow = 'arrow_downward';

                if (!self.mobileAdvanceSetting) {

                    advacneSettingArrow = 'arrow_downward';

                } else {

                    advacneSettingArrow = 'arrow_upward';

                }
                return advacneSettingArrow;
            },
        },
        mounted() {

            var sh = new Shopify();
            sh.buildPopup(this, 'Details');
            self.replaceTxtAreaVal();
            this.setImageLink();


        },
        watch: {
            steps(val) {
                if (this.currentStep > val) {
                    this.currentStep = val
                }
            },
            dialog(val) {
                val || this.close()
            }
        },
    }

</script>
