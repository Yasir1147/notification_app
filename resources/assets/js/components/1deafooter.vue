<template>
    <v-footer class="mt-5 pa-5 appfooter">
        <v-container grid-list-md text-xs-center white>
            <v-layout row wrap class="relatedSection">
                <v-flex xs12>
                    <h2 :class="{'mb-2' : $vuetify.breakpoint.mdAndDown, 'mb-3' : $vuetify.breakpoint.mdAndUp}">Check Out Our Other Awesome Apps</h2>
                </v-flex>
                <v-flex v-for="(apps,index) in relatedApps" :key="index" lg3 md4 sm6 xs12>
                    <a :href="apps.link.prevent"><img :src="apps.avatar"></a>
                </v-flex>
            </v-layout>
        </v-container>
    </v-footer>
</template>

<script>
export default {
    name:'ideafooter',
    data(){
        return{
            relatedApps:[
                {
                    link: '#',
                    avatar :'../images/money-bar.png'
                },
                {
                    link: '#',
                    avatar :'../images/currency-viagra.png'
                },
                {
                    link: '#',
                    avatar :'../images/heavenly-upsell.png'
                },
                {
                    link: '#',
                    avatar :'../images/leadgasm.png'
                }
            ]
        }
    },
    methods:{

    }
}
</script>

<style scoped>

</style>
