<template>
    <div>
        <transition name="slide-fade">
            <integrity v-on:showBar="hideIntegrity" style="margin-top: 25px;" v-show="hide_integrity"></integrity>
        </transition>
        <v-navigation-drawer
            fixed
            :clipped="$vuetify.breakpoint.mdAndUp"
            v-model="drawer"
            hide-overlay
            enable-resize-watcher
            mobile-break-point="960"
            width="220"
            app
            style="margin-top: 0;max-height: calc(100% - 0px)"
            v-bind:style="{backgroundColor: '#3c2a82'}"
            class="sideBar"
            >



            <v-img src="../images/rb-logo.png" class="log-brand-app"></v-img>



            <v-list class="pt-0 left-side-items" dense dark>
                <div v-for="item in items" class="menu-item">
                    <v-list-tile
                            slot="item"
                            :to="item.path == '#' ? '' : item.path"
                            :exact="item.exact"
                            :value="item.active"
                            :key="item.title"
                            active-class="selected-tab">
                        <v-list-tile-action>
                            <v-tooltip bottom>
                                <v-icon dark slot="activator">{{item.icon}}</v-icon>
                                <span>{{ item.title }}</span>
                            </v-tooltip>
                        </v-list-tile-action>
                        <v-list-tile-content>
                            <v-list-tile-title>{{ item.title }}</v-list-tile-title>
                        </v-list-tile-content>
                    </v-list-tile>
                </div>
            </v-list>
        </v-navigation-drawer>
        <v-toolbar
            id="nav-draw"
            color="topBar"
            dark
            app
            fixed
            flat
            >
            <v-toolbar-title class="ml-0">
                <!--<v-toolbar-side-icon @click.stop="drawer = !drawer"></v-toolbar-side-icon>-->
                <!--<span class="hidden-sm-and-down">Sticky Bar</span>-->
                <v-toolbar-side-icon @click.stop="drawer = !drawer" class="mb-0 mt-0 mr-3 toggle-burger primary--text"></v-toolbar-side-icon>
                <span class="hidden-sm-and-down title primary--text">Revenue Booster<span class="pl-2 caption"> by Era Of Ecom</span></span>
            </v-toolbar-title>

            <v-switch
                    v-model="globals.dark"
                    light
                    hide-details
                    class="viewSwitch"
                    color="primary"
            ></v-switch>

            <v-menu offset-y z-index="97">
                <v-btn
                        icon
                        slot="activator"
                        class="primary--text"
                        style="border:none"
                >
                    <v-icon>apps</v-icon>
                </v-btn>

                <v-list class="all-listed-app sideBar">
                    <v-list-tile target="_blank" href="https://apps.shopify.com/money-money-bar">
                        <v-list-tile-title title="Money Money Bar">
                            <img src="../../../../public/images/mmb-logo.png">
                        </v-list-tile-title>
                    </v-list-tile>
                    <v-list-tile target="_blank" href="https://apps.shopify.com/buy-or-die">
                        <v-list-tile-title title="Count Drac Timer">
                            <img src="../../../../public/images/cdt-logo.png">
                        </v-list-tile-title>
                    </v-list-tile>
                    <v-list-tile target="_blank" href="https://apps.shopify.com/trackify-1">
                        <v-list-tile-title title="Trackify X">
                            <img src="../../../../public/images/trackify-x-logo.png">
                        </v-list-tile-title>
                    </v-list-tile>
                    <v-list-tile target="_blank" href="https://apps.shopify.com/gdpr-bilal">
                        <v-list-tile-title title="GDPR Buster">
                            <img src="../../../../public/images/gdbr-logo.png">
                        </v-list-tile-title>
                    </v-list-tile>
                    <v-list-tile target="_blank" href="https://apps.shopify.com/rr-linx-bringing-your-links-to-life">
                        <v-list-tile-title title="RR Linx">
                            <img src="../../../../public/images/rr-links-logo.png">
                        </v-list-tile-title>
                    </v-list-tile>
                </v-list>
            </v-menu>


        </v-toolbar>
    </div>
</template>
<script>
    import Integrity from '../components/integrity.vue';
    export default {
        mounted() {
        },
        data() {
            return {
                clipped: false,
                items: [
                    {title: 'Dashboard', icon: 'dashboard', action: 'listing', path: '/listing', items: []},
                    {title: 'Time Settings', icon: 'access_time', action: 'time-setting', path: '/time_setting', items: []},
                    {title: 'Privacy Policy', icon: 'verified_user', action: 'privacy-policy', path: '/privacy-policy', items: []},
                    {title: 'FAQS', icon: 'help_outline', action: 'faqs', path: '/faqs', items: []},
                ],
                drawer: true,
                mini: false,
                right: null,
                hide_integrity: true,
            }
        },
        components: {
            'integrity': Integrity
        },
        methods: {
            hideIntegrity(a) {
                this.hide_integrity = a;
            },
        }
    }
</script>
