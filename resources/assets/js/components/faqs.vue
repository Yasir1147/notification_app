<template>
    <v-container grid-list-md text-xs-center>
        <v-flex xs-12>
            <v-card flat color="ideaCore" dark>
                <v-container grid-list-md class="appContainer">
                    <v-layout row wrap pa-0 pl-5>
                        <v-flex x12 mx-auto pa-0 class="appheader" >
                            <h1>{{appName}}</h1>
                            <!--<p class="mb-0">{{appTagLine}}</p>-->
                        </v-flex>
                    </v-layout>
                </v-container>
                <!-- <v-toolbar-side-icon></v-toolbar-side-icon> -->
            </v-card>
        </v-flex>
        <v-expansion-panel class="app-faq">
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">The button, variant pickers, etc in the Sticky Button bar look funny or are the wrong size</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">All these features such as font size, font type, and color of the font that are to be displayed with the Sticky Add To Cart are editable through the general settings of the application and can be used while you're setting up any campaigns.</v-card-text>
                        <v-img
                                class="white--text faq-image"
                                src="/images/Image_1_Sticky_Cart.png"
                        ></v-img>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">How do I install EZ Cart & Checkout Sticky?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">In order for the sticky bar to be displayed on your product pages, you only have to ensure that the application is enable from the app settings. There is no second installation required or code to be inserted into every product page.

                            In case of the application being enabled and still the sticky bar not getting displayed, please contact our support for assistance.
                        </v-card-text>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">I've upgraded or changed themes. How do I reinstall EZ Cart & Checkout Sticky?</div>
                <v-flex xs12>
                    <v-card>

                        <v-card-text class="marginLeft">The EZ Cart & Checkout Sticky are not dependent on the theme of your store. So no changes should be made whenever you change themes neither are there any re-installation steps required.
                            In case the bar does not get displayed when you changed themes. Please check the account settings and update them to make it compatible with your new theme.


                            Thank you for joining getting started article. Let’s discuss, So by default Sticky Cart + Checkout GOAT app automatically be setup with  all Basic Settings and app should start in your store.

                            Let’s discuss one by one all Basic Settings options.

                        </v-card-text>
                        <!--bar status-->
                            <v-card-text class="headline">
                                1. Status:
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/Image_2_Sticky_Cart.png"
                            ></v-img>
                            <v-card-text>
                                Make sure app status must be enabled in order to display whole EZ Cart & Checkout Sticky app into your store.
                                By changing the campaign status to inactive, the campaigns or any specific campaign can be made inactive.
                            </v-card-text>
                        <!--bar status-->
                        <!--bar position-->
                            <v-card-text class="headline">
                                2. Positions:
                            </v-card-text>
                            <v-card-text>
                                Desktop positioning of the bar.
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/Image_3_Sticky_Cart.png"
                            ></v-img>
                            <v-card-text>
                                Mobile positioning of the bar.
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/Image_4_Sticky_Cart.png"
                            ></v-img>
                        <!--bar position-->
                        <!--bar additional colors-->
                            <v-card-text class="headline">
                                3. Additional Colors (Optional):
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/Image_5_Sticky_Cart.png"
                            ></v-img>
                            <v-card-text>
                                Please note that by default, the Shopify Theme on your store will be used when applying colors to Product Name, Price, and campaign price. However, you are allowed to use custom colors by changing the setting through the additional colors section.
                            </v-card-text>
                        <!--bar additional colors-->
                        <!--bar add to cart-->
                            <v-card-text class="headline">
                                4. Buy/Add To Cart button (Optional):
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/buyToAddCart.png"
                            ></v-img>
                            <v-card-text>
                                When the Buy/Add To Cart button is installed on your store - all default settings are applied to your store. However, by using these settings, the users are allowed to change button text and style according to their needs.
                                Through these settings, the user can also skip the cart page which can be used to send their customers directly to the checkout page.

                            </v-card-text>
                        <!--bar add to cart-->
                        <!--bar variants optional-->
                        <v-card-text class="headline">
                            5. Variants (Optional):
                        </v-card-text>
                        <v-img
                                class="white--text faq-image"
                                src="/images/variants.png"
                        ></v-img>
                        <v-card-text>
                            By default, the variant settings are to display variants from the product page. If there are no variants, nothing will be displayed. However, through these setting variant options can be edited separately for both mobile and desktop.
                        </v-card-text>
                        <!--bar variants optional-->
                        <!--bar quantity optional-->
                            <v-card-text class="headline">
                                6. Quantity Box (Optional):
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/quantity.png"
                            ></v-img>
                            <v-card-text>
                                As per the default settings of the application, if the quantity box is left unchecked then the quantity will not be displayed. However, this does not affect any information available on the product page.
                            </v-card-text>
                        <!--bar variants optional-->
                        <!--bar social sharing-->
                            <v-card-text class="headline">
                                6. Quantity Box (Optional):
                            </v-card-text>
                            <v-img
                                    class="white--text faq-image"
                                    src="/images/Image_9_Sticky_Cart.png"
                            ></v-img>
                            <v-card-text>
                                By default the share option is left invisible. However, with optional setting the social media sharing option can be enabled and your users will then be allowed to share your products on to their social channels with only a click
                            </v-card-text>
                        <!--bar social sharing-->
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">Will EZ Cart & Checkout Sticky allow customers to Buy any Out of Stock or Sold Out products/variants?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">This option is depending on your store products/variants inventory settings
                        </v-card-text>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
            <div slot="header" class="headline">How to install EZ Cart & Checkout Sticky app in my new theme?</div>
            <v-flex xs12>
                <v-card>
                    <v-card-text class="marginLeft">Well, EZ Cart & Checkout Sticky app will automatically ne installed in all current and future themes of your store. We are using Shopify advanced Script Tag API that will automatically insert our scripts into your store and start showing EZ Cart & Checkout Sticky widget 🙂 You will be able to find more details of Script Tag API .
                        <a href="https://help.shopify.com/api/reference/scripttag" target="_blank">Here</a>
                    </v-card-text>
                </v-card>
            </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">How do I change the size of the text in the EZ Cart & Checkout Sticky bar?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">The size of the text can be edited at any time by navigating into the campaign’s messaging. From there you are allowed to change the size and weight of the font according to your requirement.
                        </v-card-text>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">How do I hide the compare at prices in the Sticky Buy Now Button bar?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">To hide the compare at prices, uncheck the boxes Show Compare At Price in the Desktop and Mobile sections of the app.
                        </v-card-text>
                    </v-card>
                </v-flex>
                <v-img
                        class="white--text faq-image"
                        src="/images/compare.png"
                ></v-img>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
            <div slot="header" class="headline">Is EZ Cart & Checkout Sticky compatible with buy on Amazon apps?</div>
            <v-flex xs12>
                <v-card>
                    <v-card-text class="marginLeft">Yes. Please contact support so we can make the necessary tweaks to your account settings.
                    </v-card-text>
                </v-card>
            </v-flex>
        </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">Is EZ Cart & Checkout Sticky compatible with upsell apps?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">No, EZ Cart & Checkout Sticky Button is incompatible with most upsell apps.
                        </v-card-text>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
            <v-expansion-panel-content class="panel-height">
                <div slot="header" class="headline">What if we have more questions?</div>
                <v-flex xs12>
                    <v-card>
                        <v-card-text class="marginLeft">We are only an email away. Send all your queries to <a href="mailto:support@1dea.co">Here</a>  and will be happy to answer all of your questions.

                        </v-card-text>
                    </v-card>
                </v-flex>
            </v-expansion-panel-content>
        </v-expansion-panel>
    </v-container>
</template>
<script>
    import Shopify from "../slugs/Shopify";

    export default {
        name:'ideaheder',
        data(){
            return{
                appName: 'Frequently asked questions page',
                appTagLine: 'Frequently asked questions'
            }
        },
        methods:{

        },
        mounted() {
            var sh = new Shopify();
            sh.buildBar(this, 'Frequently asked questions');
            $('#intercom-container .intercom-launcher-frame').css({'bottom' : '20px'});
        }
    }
</script>

<style scoped>

</style>