<template>
    <div>
        <integrity></integrity>

        <v-card class="py-4">
            <v-tabs fixed-tabs>

            <v-tab
                v-for="(item,index) in items"
                :key="index"
                v-on:click="calStatics(item.value)">
                {{item.name}}
            </v-tab>

        </v-tabs>
        </v-card>

        <v-card>
            <v-layout row wrap>
                <v-flex :class="($vuetify.breakpoint.smAndUp) ? 'xs10 offset-xs1' : 'xs12' " >
                    <v-layout row wrap>
                        <v-flex md6 :class="($vuetify.breakpoint.mdAndUp) ? 'pr-4' : '' " >
                            <v-card>
                                <v-layout row wrap class="viewPanel topPanels">
                                    <v-flex sm6>
                                        <v-card-title primary-title style="display: block">
                                            <div class="headline">Total Views</div>
                                            <h3>{{this.totalViews}}</h3>
                                        </v-card-title>
                                    </v-flex>
                                    <v-flex sm6>
                                        <img src="../../../../public/images/views-icon.png">
                                    </v-flex>
                                </v-layout>
                            </v-card>
                        </v-flex>
                        <v-flex md6>
                            <v-card>
                                <v-layout row wrap class="clickPanel topPanels">
                                    <v-flex sm6>
                                        <v-card-title primary-title style="display: block">
                                            <div class="headline">Total Click</div>
                                            <h3>{{this.totalImpress}}</h3>
                                        </v-card-title>
                                    </v-flex>
                                    <v-flex sm6>
                                        <img class="pt-4" src="../../../../public/images/clicks-icon.png">
                                    </v-flex>
                                </v-layout>
                            </v-card>
                        </v-flex>
                    </v-layout>
                </v-flex>
            </v-layout>
        </v-card>

        <v-card class="pt-4">
            <v-tabs fixed-tabs v-model="active_tab">

            <v-tab href="#tab-1" class="primary--text" v-on:click="loadListing('auto')">
                Auto Popups
            </v-tab>
            <v-tab href="#tab-2" class="primary--text" v-on:click="loadListing('manual')">
                Manual Popups
            </v-tab>
        </v-tabs>
        </v-card>

        <v-card flat>
            <div v-if="showDataTable">
                <v-layout row wrap class="listing-fsb">
                    <v-flex xs10 offset-xs1>

                        <v-toolbar flat>
                            <v-toolbar-title>My Popup</v-toolbar-title>
                            <v-spacer></v-spacer>
                            <v-btn v-if="showPopupButton" flat class="fsb-appCta primary right text-capitalize font-weight-medium" @click.native="create()">
                                <v-icon left dark>add_circle_outline</v-icon>
                                Create New Popup
                            </v-btn>
                        </v-toolbar>
                        <v-flex xs12 mt-1 mb-4>
                            <v-text-field
                                    v-model="search"
                                    append-icon="search"
                                    label="Type To Search Your Popup"
                                    single-line
                                    hide-details
                                    outline
                                    solo
                                    class="listing-textfield fsb-textfield"
                                    flat
                            ></v-text-field>

                        </v-flex>
                        <v-data-table
                                :headers="headers"
                                :items="saveSettings"
                                :search="search"
                                hide-actions
                                class="elevation-1 main-listing-table"
                        >

                            <template slot="items" slot-scope="props">

                                <td class="text-xs-left">
                                    <v-flex xs12>
                                        <v-img

                                                :src='imageUrl(props.item.details.imageUrl)'
                                                cover
                                        ></v-img>
                                    </v-flex>
                                </td>
                                <td>{{ props.item.product_name }}</td>
                                <td class="justify-center">
                                    <v-btn flat
                                           icon
                                           color="primary"
                                           @click="editItem(props.item)"
                                           style="border:none"
                                    >
                                        <v-icon
                                                size="20px"
                                        >
                                            edit
                                        </v-icon>
                                    </v-btn>
                                    <v-btn flat
                                           icon
                                           color="primary"
                                           @click="deleteItem(props.item)"
                                           style="border:none"
                                    >
                                        <v-icon
                                                size="20px"
                                        >
                                            delete
                                        </v-icon>
                                    </v-btn>
                                </td>
                            </template>
                            <v-alert slot="no-results" :value="true" color="error" icon="warning">
                                Your search for "{{ search }}" found no results.
                            </v-alert>
                        </v-data-table>
                    </v-flex>
                </v-layout>
            </div>
        </v-card>





        <!--<v-container name="slide-fade" v-show="firstBarSection">-->
            <!--<v-layout>-->
                <!--<v-flex row wrap xs12 class="text-xs-center request-card pa-0 firstBarview">-->
                    <!--<h3 class="pt-2"-->
                        <!--:class="{'mb-2' : $vuetify.breakpoint.mdAndDown, 'mb-3' : $vuetify.breakpoint.mdAndUp}">-->
                        <!--You can create a Sales Popup by clicking the "Create  New popup" button below-->
                    <!--</h3>-->
                    <!--<v-btn class="mt-3 pa-3 pl-4 pr-4 app-cta white&#45;&#45;text" color="ideaCore"-->
                           <!--@click="create(); firstBarSection=!firstBarSection;">Create New popup-->
                    <!--</v-btn>-->

                <!--</v-flex>-->
            <!--</v-layout>-->
        <!--</v-container>-->

    </div>
</template>
<script>
    import config from '../config/configuration.json';
    import Integrity from './integrity.vue';
    import Shopify from "../slugs/Shopify";

    export default {
        components: {
            'integrity': Integrity,
        },
        data() {
            self = this;
            return {
                search: '',
                //active: null,
                active_tab:'tab-1',
                headers: [
                    {text: 'Image', value: 'image_name'},
                    {
                        text: 'Popup Name',
                        align: 'left',
                        value: 'product_name'
                    },
                    {text: 'Actions', value: 'name', sortable: false}
                ],
                items: [
                    {name: 'Today', value: 'today'},
                    {name: 'Yesterday', value: 'yesterday'},
                    {name: '7 days', value: '-7 days'},
                    {name: '14 days', value: '-14 days'},
                    {name: '30 days', value: '-30 days'},
                    {name: '90 days', value: '-90 days'},
                    {name: 'All time', value: 'all'},
                ],
                popups_filter: [
                    {name: 'Auto', value: 'auto'},
                    {name: 'Manual', value: 'manual'},
                ],


                configuration: config,
                settings: {
                },
                saveSettings: [],
                sh: null,
                firstBarSection: false,
                totalViews:'',
                totalImpress:'',
                showDataTable: false,
                showPopupButton:false
            };
        },
        methods: {

            // edit load with data
            editItem(data) {
                sessionStorage.setItem('params', JSON.stringify(data));
                self.$router.push({path: '/bar', query: {'action': 'edit', 'params': data}});
            },

            calStatics (val){

                self = this;
                axios.post('/fetch-statics', {
                    'view_dur': val
                }).then(function (response) {
                    self.totalViews  = response.data.total_views;
                    self.totalImpress = response.data.total_impre;
                });


            },

            imageUrl(url) {
                return url;
            },

            create() {
                self.$router.push({path: '/bar', query: {'action': 'created'}});
            },

            deleteItem(data) {
                var self = this;
                self.sh.Modal.confirm("Are you sure you want to delete this Popup?", function (result) {
                    if (result) {
                        axios.post('settings/settings-delete', {
                            'id': data.id
                        }).then(function (response) {
                            if (response.data.status) {
                                self.loadListing();
                                // const index = self.saveSettings.indexOf(data);
                                // self.saveSettings.splice(index, 1);
                            }
                        });
                    }
                });
            },

            loadListing(popup_type) {

                self = this;


                // get all bars
                axios.post('/settings',{
                    'type': popup_type
                }).then(function (response) {
                    if (response.data !== '') {
                        self.saveSettings = response.data;
                        console.log(self.saveSettings);
                        self.showPopupButton = (popup_type=='manual'? 'true':'');
                        self.showDataTable = true;
                    } else {
                        self.showDataTable = false;
                        self.firstBarSection = true;
                    }

                });
            },


        },


        created() {
            // show all bars in dashboard
            self = this;
            self.calStatics('today');
            self.loadListing('auto');

        },
        mounted() {
            var sh = new Shopify();
            sh.buildPopup(this, 'Dashboard');
            this.sh = sh.sh;
            $('#intercom-container .intercom-launcher-frame').css({'bottom': '20px'});
        },
        watch: {
        },
    }

</script>
