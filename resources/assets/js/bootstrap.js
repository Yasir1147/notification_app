
import 'material-design-icons-iconfont/dist/material-design-icons.css'

import '@mdi/font/css/materialdesignicons.css'

import { library } from "@fortawesome/fontawesome-svg-core";
import {
    faTwitter,
    faFacebookF,
    faGooglePlusG,
    faLinkedinIn,
    faPinterestP,
    faTumblr,
    faWhatsapp

} from "@fortawesome/free-brands-svg-icons";

library.add(faTwitter, faFacebookF, faGooglePlusG, faLinkedinIn, faPinterestP, faTumblr, faWhatsapp);

import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";

import _ from 'lodash';

import Vue from 'vue';

import VueRouter from 'vue-router';

import Vuetify from 'vuetify';

import j from "jquery";

import axios from 'axios';

import globals from './slugs/mixins';

window._ = _;

window.$ = j;

window.Vue = Vue;

Vue.use(VueRouter);

// Helpers
import colors from 'vuetify/es5/util/colors';

Vue.use(Vuetify, {
    theme: {
        primary: "#6784bf", // #E53935
        secondary: colors.indigo.lighten4, // #FFCDD2
        accent: colors.indigo.base, // #3F51B5
        ideaCore: "3c2a82",
        stepperColor: "#39475a",
        sideBar:"#244195",
        topBar:"#e1e5f0"
    }
});


/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = axios;

window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.projectCSRF;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

