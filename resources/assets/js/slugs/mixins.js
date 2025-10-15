import Vue from 'vue';

var globals = {
    dark: false
};

Vue.mixin({
    data(){
        return { globals }
    }
});

export default globals;