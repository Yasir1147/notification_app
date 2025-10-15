import VueRouter from 'vue-router';

var routes = [
   
   
    { path: '*', redirect: '/listing' },
    { path: '/listing', component: require('./components/listing') },
    { path: '/notification', component: require('./views/notification') },
    { path: '/bar', component: require('./views/bar') },
    { path: '/faqs', component: require('./components/faqs') },
    { path: '/privacy-policy', component: require('./components/privacy-policy') },
    { path: '/time_setting', component: require('./components/time-setting')},

];

export default new VueRouter({
        
    routes: routes
    
});