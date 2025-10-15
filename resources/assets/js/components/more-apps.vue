<template>
    <div>
        <ideafooter></ideafooter>
    </div>
</template>


<script>
    import IdeaFooter from './1deafooter.vue';
    import Shopify from "../slugs/Shopify";
    export default {
        components: {
            'ideafooter': IdeaFooter,
        },
        data(){
            return{
                appName: 'More Apps Page',
                appTagLine: 'Our different apps'
            }
        },
        methods:{

        },
        mounted() {
            var sh = new Shopify();
            sh.buildBar(this, 'More Apps');
            $('#intercom-container .intercom-launcher-frame').css({'bottom' : '20px'});
        }
    }
</script>

<style scoped>

</style>