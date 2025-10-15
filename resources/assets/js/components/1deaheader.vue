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
        <div class="lower-header">
            <v-flex xs12 sm8 class="text-xs-center request-card pa-0 offset-xs2">
                <v-card light class="v-toolbar">
                <v-card-text :class="{'pa-2':$vuetify.breakpoint.xsOnly ,'pa-3': $vuetify.breakpoint.smAndUp, 'pa-4': $vuetify.breakpoint.mdAndUp}">
                    <h2 :class="{'mb-2' : $vuetify.breakpoint.mdAndDown, 'mb-3' : $vuetify.breakpoint.mdAndUp}">Free Installation Help to Match Your Theme</h2>
                    <p class="mb-0 hidden-xs-only"> We want Sticky Buy Now Button to look amazing on your store! If it's not looking quite right, take advantage of our free installation service</p>
                    <v-btn class="mt-3 pa-2 pl-3 pr-3 app-cta white--text" color="ideaCore">Request Help</v-btn>
                </v-card-text>
                </v-card>
            </v-flex>       
        </div>       
    </v-flex>  
    
</template>


<script>
export default {
    name:'ideaheder',
    data(){
        return{            
            appName: 'Sticky Buy Now Button',
            appTagLine: 'Explode Sales On Your Product Page'   
        }
    },
    methods:{
        
    }
}
</script>

<style scoped>

</style>