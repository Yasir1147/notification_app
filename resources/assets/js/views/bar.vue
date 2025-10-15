<template>
    <div>
        <div grid-list-md class="main-landing-bar">

            <v-stepper v-model="currentStep" complete v-if="showForm" class="mb-4 gameSteppersSection">
                <v-stepper-header>
                    <template v-for="(item,index) in steps">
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
                            v-for="(item,index) in steps"
                            :key="`${index}-content`"
                            :step="index+1"
                    >   <!--general settings-->
                        <v-card v-if="index==0" flat>
                            <v-card-text class="pa-0">
                                <v-container grid-list-xl text-xs-center class="py-0">
                                    <v-layout row wrap class="single-settings">
                                        <v-flex lg8 class="block">
                                            <v-card flat>
                                                <v-layout row wrap>
                                                    <v-flex lg6>
                                                        <v-card-text class="inner-sub-heading text-xs-left pa-0">{{configuration.productName}}:</v-card-text>
                                                        <v-autocomplete
                                                                label="e.g. Adidas Classic Bag"
                                                                :items="showProducts"
                                                                :loading="offerLoader"
                                                                :search-input.sync="searchProduct"
                                                                item-text="title"
                                                                return-object
                                                                name="[TITLE]"
                                                                outline
                                                                v-model="settings.productNameValue"
                                                                @change="autoFiled(val)"
                                                                class="fsb-textfield"
                                                        ></v-autocomplete>
                                                    </v-flex>

                                                    <v-flex lg6 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.cityName}}:</v-card-text>
                                                        <v-text-field
                                                            label="e.g. Toronto"
                                                            required
                                                            v-model="settings.cityNameVal"
                                                            persistent-hint
                                                            outline
                                                            name="[CITY]"
                                                            @input="replaceTxtAreaVal"
                                                            class="fsb-textfield"
                                                            ></v-text-field>
                                                    </v-flex>

                                                    <v-flex lg6 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.pro_state}}:</v-card-text>
                                                        <v-text-field
                                                            label="e.g. British Columbia"
                                                            v-model="settings.provienceValue"
                                                            name="[PROVINCE]"
                                                            @input="replaceTxtAreaVal"
                                                            persistent-hint
                                                            outline
                                                            class="fsb-textfield"
                                                            ></v-text-field>
                                                    </v-flex>

                                                    <v-flex lg6 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.countryName}}:</v-card-text>
                                                        <v-text-field
                                                            label="e.g. Canada"
                                                            v-model="settings.countryValue"
                                                            name="[COUNTRY]"
                                                            @input="replaceTxtAreaVal"
                                                            persistent-hint
                                                            outline
                                                            class="fsb-textfield"
                                                            ></v-text-field>
                                                    </v-flex>

                                                    <v-flex lg6 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.productPageUrl}}:</v-card-text>
                                                        <v-text-field
                                                            label="https://www.myshopify.com/collections/product-slug"
                                                            persistent-hint
                                                            name="[TITLE-WITH-LINK]"
                                                            v-model="settings.productUrl"
                                                            @input="replaceTxtAreaVal"
                                                            outline
                                                            class="fsb-textfield"
                                                            ></v-text-field>

                                                    </v-flex>

                                                    <v-flex lg6 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.imageUrl}}:</v-card-text>
                                                        <v-text-field
                                                            label="https://"
                                                            v-model="settings.imageUrl"
                                                            @input="changeImgUrl"
                                                            persistent-hint
                                                            outline
                                                            class="fsb-textfield"
                                                        >
                                                        </v-text-field>
                                                    </v-flex>
                                                    <v-flex lg12 py-0>
                                                        <v-card-text class="inner-sub-heading text-xs-left px-0 pb-0">{{configuration.msgArea}}:</v-card-text>
                                                        <v-textarea
                                                            outline
                                                            name="input-7-4"
                                                            v-model="settings.msgBoxValue"
                                                            @input="replaceTxtAreaVal"
                                                            hint="Someone from [CITY], [COUNTRY] recently purchased [TITLE-WITH-LINK] [TIME-AGO]"
                                                            class="fsb-textfield"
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
                                        <v-flex lg4>
                                            <v-layout justify-center  row wrap mb-12 name="slide-fade" class="ma-0" id="preview-pane">
                                                <v-card-text class="inner-sub-heading text-xs-left pa-0">Popup Preview:</v-card-text>
                                                <div>
                                                    <v-card  class="white--text">
                                                        <v-layout  justify-end class="ma-0" v-if="shop_time_setting != null && shop_time_setting.showCloseButton">
                                                            <v-icon  class="close_icon">close</v-icon>
                                                        </v-layout>
                                                        <v-layout row class="ma-0">
                                                            <v-flex sm4 pa-0 d-flex align-center>
                                                                <img
                                                                        :src="product.img"
                                                                        class="productThumbnail"
                                                                >
                                                            </v-flex>
                                                            <v-flex sm8 v-bind:style="{background: (settings.customizePopupBackgroundColorValue !== false ? settings.popupBackgroundColorValue.hex : '#ffffff')}">
                                                                <v-card-title primary-title>
                                                                    <div class="outputMsg" v-bind:style="{ color: (settings.customizeTextColorValue !== false ? settings.textColorValue.hex : '#ffffff')}">{{settings.selesPopupData}}</div>
                                                                </v-card-title>
                                                                <v-card-actions>
                                                                    <div class="linkText">
                                                                        <a target="_blank" style="text-decoration: none" :href="settings.productUrl" v-bind:style="{color:(settings.customizelinkTextColorValue !== false ? settings.linkTextColorValue.hex : '#F50000')}">
                                                                            {{settings.linkText}}
                                                                        </a>
                                                                    </div>
                                                                </v-card-actions>
                                                                <v-card-actions class="timPos">
                                                                    <span  v-bind:style="{color:(settings.customizetimeStampColorValue!== false ?settings.timeStampColorValue.hex:'#000000')}"> {{settings.timeAgo}}</span>
                                                                </v-card-actions>
                                                            </v-flex>
                                                        </v-layout>
                                                    </v-card>
                                                </div>
                                            </v-layout>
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

                                        <v-flex lg8 class="block">
                                            <v-layout row wrap>

                                                <v-card  flat>
                                                    <v-container pt-0>
                                                        <v-layout row wrap>
                                                            <v-flex xs12 py-0 pl-0>
                                                                <v-card-text class="inner-sub-heading px-0 pb-0">Popup Styling:</v-card-text>
                                                            </v-flex>
                                                            <v-flex lg6 class="pickerWrap" :class="($vuetify.breakpoint.smAndUp) ? 'py-0 pl-0' : 'pa-0'">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.popupBackgroundColorPopOpen = !configuration.popupBackgroundColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                       style="width: 100%"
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
                                                            <v-flex lg6 class="pickerWrap" :class="($vuetify.breakpoint.smAndUp) ? 'py-0 pl-0' : 'pa-0'">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.textColorPopup = !configuration.textColorPopup"
                                                                       flat
                                                                       depressed
                                                                       style="width: 100%"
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
                                                            <v-flex lg6 class="pickerWrap" :class="($vuetify.breakpoint.smAndUp) ? 'py-0 pl-0' : 'pa-0'">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.linkTextColorPopOpen = !configuration.linkTextColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                       style="width: 100%"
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
                                                            <v-flex lg6 class="pickerWrap" :class="($vuetify.breakpoint.smAndUp) ? 'py-0 pl-0' : 'pa-0'">
                                                                <v-btn class="icon-buttons left app-color-cta ml-0"
                                                                       v-on:click="configuration.timeStampColorPopOpen = !configuration.timeStampColorPopOpen"
                                                                       flat
                                                                       depressed
                                                                       style="width: 100%"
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
                                        <v-flex lg4>
                                            <v-layout justify-center  row wrap mb-12 name="slide-fade" class="ma-0" id="preview-pane">
                                                <v-card-text class="inner-sub-heading text-xs-left pa-0">Popup Preview:</v-card-text>
                                                <div>
                                                    <v-card  class="white--text">
                                                        <v-layout  justify-end class="ma-0" v-if="shop_time_setting != null && shop_time_setting.showCloseButton">
                                                            <v-icon  class="close_icon">close</v-icon>
                                                        </v-layout>
                                                        <v-layout row class="ma-0">
                                                            <v-flex sm4 pa-0 d-flex align-center>
                                                                <img
                                                                    :src="product.img"
                                                                    class="productThumbnail"
                                                                >
                                                            </v-flex>
                                                            <v-flex sm8 v-bind:style="{background: (settings.customizePopupBackgroundColorValue !== false ? settings.popupBackgroundColorValue.hex : '#ffffff')}">
                                                                <v-card-title primary-title>
                                                                    <div class="outputMsg" v-bind:style="{ color: (settings.customizeTextColorValue !== false ? settings.textColorValue.hex : '#ffffff')}">{{settings.selesPopupData}}</div>
                                                                </v-card-title>
                                                                <v-card-title>
                                                                    <div class="linkText">
                                                                        <a target="_blank" :href="settings.productUrl" v-bind:style="{color:(settings.customizelinkTextColorValue !== false ? settings.linkTextColorValue.hex : '#F50000')}">
                                                                            {{settings.linkText}}
                                                                        </a>
                                                                    </div>
                                                                </v-card-title>
                                                                <v-card-actions class="timPos">
                                                                    <span  v-bind:style="{color:(settings.customizetimeStampColorValue!== false ?settings.timeStampColorValue.hex:'#000000')}"> {{settings.timeAgo}}</span>
                                                                </v-card-actions>
                                                            </v-flex>
                                                        </v-layout>
                                                    </v-card>
                                                </div>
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
        </div>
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
                $shop_name:'',
                showProducts:[],
                searchProduct : '',
                offerLoader : false,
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

                shop_time_setting: null,
                showForm: false,
                hideNewBarButton: false,
                saveSettings: [],
                showDataTable: true,
                showCloseButton: true,
                popup_type:''
            };
        },
        methods: {
            editItem(data) {

                if (data !== '') {

                    self.settings = _.merge(_.clone(defaults),data.details);
                    self.settings.id = data.id;
                    self.settings.popup_type=data.popup_type;
                    self.showForm = true;
                    self.showForm = true;
                    self.initPreview();
                }
            },
            autoFiled:function(val){
                setTimeout(function(){
                    self.settings.productUrl="https://"+self.shop_name +"/products/"+self.showProducts[0].handle;
                    self.settings.imageUrl=self.showProducts[0].image.src;
                    self.product.img= self.showProducts[0].image.src;
                    self.replaceTxtAreaVal();
                    ;
                }, 3000);
            },
            replaceTxtAreaVal: function (event) {
                let findVal = false;
                let msg = self.settings.msgBoxValue;
                let html = null, linkText;
                self.settings.linkTextStatus = false;
                for (var i = 0; i < self.pro_attr_array.length; i++) {
                    if (self.settings.msgBoxValue.indexOf(self.pro_attr_array[i]) >= 0) {
                        findVal = true;
                        var re = new RegExp(self.escapeRegex(self.pro_attr_array[i]), "g");
                        if (self.pro_attr_array[i] == "[TITLE-WITH-LINK]") {
                            html = msg;
                            self.settings.linkText = $("input[name='[TITLE]']").val();
                            self.settings.linkTextStatus = true;
                            msg = msg.replace(re, '');
                        } else if (self.pro_attr_array[i] == "[TIME-AGO]") {
                            self.settings.timeAgo = self.timeAgo;
                            msg = msg.replace(re, "");
                        } else {

                            msg = msg.replace(re, $("input[name='" + self.pro_attr_array[i] + "']").val());
                        }
                    }
                }
                if (html != null) {
                    $('.outputMsg').html(msg);
                    self.settings.selesPopupData = msg;

                } else {

                    self.settings.selesPopupData = msg;
                    $('.outputMsg').html(msg);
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
                self.settings.popup_type='manual';
                self.debouncedGetCat = _.debounce(self.getProducts, 750);
                self.showForm = true;
                self.initPreview();
            },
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


            getProducts(){

                var self = this;
                var searchCondition = '';
                searchCondition = self.searchProduct;
                console.log(searchCondition);
                const url = '/get-products?search=' + searchCondition;
                axios.get(url).then((resp) => {

                    self.shop_name =  resp.data.shop_name;
                    self.shop_time_setting =  JSON.parse(resp.data.shop_time_setting);
                    self.showProducts = resp.data.data;


                });
            },
            setImageLink() {
                if (self.settings.imageUrl != "") {
                    this.product.img = self.settings.imageUrl;
                }
            },
        },
        created() {
            this.configuration.snackbar = false;
            self.debouncedGetCat = _.debounce(self.getProducts, 750);
            var callingAction = this.$route.query.action;
            if (callingAction === 'created') {
                this.create();
            }else if (callingAction === 'edit') {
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
            }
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
            searchProduct:function (){
                var self = this;
                self.debouncedGetCat();
            },
            dialog(val) {
                val || this.close()
            }
        },
    }

</script>
