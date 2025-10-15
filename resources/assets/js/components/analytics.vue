<template>
    <v-flex xs-12>
        <v-card flat color="ideaCore" dark>
            <v-container grid-list-md class="appContainer">
                <v-layout row wrap pa-0 pl-5>
                    <v-flex x12 mx-auto pa-0 class="appheader" >
                        <h1>{{appName}}</h1>
                        <p class="mb-0">{{appTagLine}}</p>
                    </v-flex>
                </v-layout>
            </v-container>
            <!-- <v-toolbar-side-icon></v-toolbar-side-icon> -->
        </v-card>
    </v-flex>

</template>


<script>
    import Shopify from "../slugs/Shopify";

    export default {
        name:'ideaheder',
        data(){
            return{
                appName: 'Analytics Page',
                appTagLine: 'Explode Sales On Your Product Page'
            }
        },
        methods:{

        },
        mounted() {
            var sh = new Shopify();
            sh.buildBar(this, 'Analytics');
        }
    }
</script>

<style scoped>

</style>