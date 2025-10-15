<template>
    <v-card class="custom-right-bar" raised v-bind:class="{hideRightBar : rightBar}">
        <div class="icon-side">
            <div class="right-bar-head" @click="toggleRightBar" title="Hide Toolbar">
                <v-icon dark>{{ rightBar ? 'chevron_right' : 'chevron_left' }}</v-icon>
            </div>
            <!--<div :class="{active : showFirst}">-->
            <!--<v-btn icon @click="showRightBar1"><v-icon color="primary">calendar_today</v-icon></v-btn>-->
            <!--</div>-->
            <!--<div :class="{active : showSecond}">-->
            <!--<v-btn icon @click="showRightBar2"><v-icon color="primary">edit</v-icon></v-btn>-->
            <!--</div>-->
            <!--<div :class="{active : showThird}">-->
            <!--<v-btn icon @click="showRightBar3"><v-icon color="primary">ondemand_video</v-icon></v-btn>-->
            <!--</div>-->
            <div :class="{active : showFourth}">
                <v-btn icon @click="showRightBar4"><v-icon color="primary">school</v-icon></v-btn>
            </div>
        </div>
        <div v-show="rightBar" class="right-options" transition="slide">
            <v-layout row wrap>
                <v-flex>
                    <v-btn style="float:right" @click="closeBar" icon>
                        <i class="material-icons">
                            close
                        </i>
                    </v-btn>
                </v-flex>
            </v-layout>

            <div v-show="showFirst" class="single-entity">
                <v-date-picker v-model="picker" reactive color="primary" class="toolbar--text"></v-date-picker>
            </div>
            <div v-show="showSecond" class="single-entity">
                <v-card flat>
                    <v-card-text class="pb-0">
                        My Tasks:
                    </v-card-text>
                    <v-card-text>
                        <v-flex xs12 v-for="(tasks,index) in userTasks" :key="index">
                            <v-text-field
                                    label="Task Title"
                                    solo
                                    placeholder="Enter Task Title"
                                    v-model="tasks.taskTitle"
                                    v-on:keyup.enter="addTask"
                            ></v-text-field>
                        </v-flex>
                        <v-btn @click="addTask" icon style="display:block;margin:0 auto" class="toolbar--text">
                            <i class="material-icons">
                                add_circle
                            </i>
                        </v-btn>
                    </v-card-text>
                </v-card>
            </div>
            <div v-show="showThird" class="single-entity">
                <v-card flat>
                    <v-card-text class="pb-0">
                        Video Idr aay gi pyaary bachoooooo :p
                    </v-card-text>
                </v-card>
            </div>
            <div v-show="showFourth" class="single-entity">
                <v-card flat>
                    <v-card-text class="rightSideContent">
                        <h3>Steps</h3>
                        <ol v-for="(step,index) in stepsListed" :key="index" v-if="step.active">
                            <li v-for="(heading,i) in step.stepsHead" :key="i">
                                {{heading}}
                            </li>
                        </ol>
                    </v-card-text>
                    <v-card-text class="rightSideContent">
                        <h3>FAQs</h3>
                        <v-expansion-panel v-for="(faq,index) in faqsListed" :key="index" v-if="faq.active">
                            <v-expansion-panel-content
                                    v-for="(singleFaq,i) in faq.faqsHead" :key="i"
                                    ripple
                            >
                                <div slot="header">
                                    <div>{{singleFaq.question}}</div>
                                </div>
                                <v-card>
                                    <v-card-text>{{singleFaq.answer}}.</v-card-text>
                                </v-card>
                            </v-expansion-panel-content>
                        </v-expansion-panel>
                    </v-card-text>
                </v-card>
            </div>
        </div>
    </v-card>
</template>

<script>
    export default {
        name: 'rightbar',
        data() {
            return {
                hideBar     : false,
                showFirst   :false,
                showSecond  :false,
                showThird   :false,
                showFourth  :false,
                rightBar    :false,
                picker      : new Date().toISOString().substr(0, 10),
                userTasks:[
                    {
                        taskTitle: '',
                        taskDetails: ''
                    }
                ],
                userNotes:[
                    {
                        noteTitle: '',
                    }
                ],
                stepsListed:[
                    {
                        name:'dashboard',
                        stepsHead:["Click 'Create New Bar' button to get started"],
                        active:false
                    },
                    {
                        name:'GenSettings',
                        stepsHead:["Give your new bar a proper name, like 'Christmas Sticky'.","Choose your call-to-action, like Add to Cart, Checkout Now, or Buy Now.","Make your call-to-action prominent by choosing one of the 9 available animations.","Optional: Customer your sold out message.","Write a success message that will show when users will add the product to cart.","If you want to customize your ez cart and checkout sticky, click on the checkbox below Style Settings","This will enable options to customize bar background, button, price, and text color options so you can customize the bar to match your brand and product page design."],
                        active:false
                    },
                    {
                        name:'DeskSettings',
                        stepsHead:["Select whether you want to show the bar on desktop as well as mobile devices.","Customize the sticky bar position by using vertical position, z-index, padding and bar position.","Define when the bar will become visible on the product page. Your bar can be always visible, after users scroll down the add to cart button or after custom scroll length."],
                        active:false
                    },
                    {
                        name:'MobSettings',
                        stepsHead:["Select whether you want to show the bar on mobile devices.","Define when the bar will become visible on the product page. Your bar can be always visible, after users scroll down the add to cart button or after custom scroll length.","Customize the sticky bar position by using bar position, position offset and z-index."],
                        active:false
                    },
                    {
                        name:'SocialSettings',
                        stepsHead:["If your visitors like your products, they just might want to share them with a friend or family member."],
                        active:false
                    }

                ],
                faqsListed:[
                    {
                        name:'dashboard',
                        faqsHead:[
                            {
                                question:"How do I install EZ Cart & Checkout Sticky?",
                                answer:"In order for the sticky bar to be displayed on your product pages, you only have to ensure that the application is enable from the app settings. There is no second installation required or code to be inserted into every product page. In case of the application being enabled and still the sticky bar not getting displayed, please contact our support for assistance."
                            },
                            {
                                question:" I've upgraded or changed themes. How do I reinstall EZ Cart & Checkout Sticky?",
                                answer:"The EZ Cart & Checkout Sticky are not dependent on the theme of your store. So no changes should be made whenever you change themes neither are there any re-installation steps required. In case the bar does not get displayed when you changed themes. Please check the account settings and update them to make it compatible with your new theme."
                            },
                            {
                                question:"How to install EZ Cart & Checkout Sticky app in my new theme?",
                                answer:"Well, EZ Cart & Checkout Sticky app will automatically ne installed in all current and future themes of your store. We are using Shopify advanced Script Tag API that will automatically insert our scripts into your store and start showing EZ Cart & Checkout Sticky widget 🙂 You will be able to find more details of Script Tag API ."
                            }
                        ],
                        active:false
                    },
                    {
                        name:'GenSettings',
                        faqsHead:[
                            {
                                question:"The button, variant pickers, etc in the Sticky Button bar look funny or are the wrong size",
                                answer:"All these features such as font size, font type, and color of the font that are to be displayed with the Sticky Add To Cart are editable through the general settings of the application and can be used while you're setting up any campaigns."
                            },
                            {
                                question:"This option is depending on your store products/variants inventory settings",
                                answer:"This option is depending on your store products/variants inventory settings"
                            },
                            {
                                question:"How do I change the size of the text in the EZ Cart & Checkout Sticky bar?",
                                answer:" The size of the text can be edited at any time by navigating into the campaign’s messaging. From there you are allowed to change the size and weight of the font according to your requirement."
                            }
                        ],
                        active:false
                    },
                    {
                        name:'DeskSettings',
                        faqsHead:[
                            {
                                question:"How do I hide the compare at prices in the Sticky Buy Now Button bar?",
                                answer:"To hide the compare at prices, uncheck the boxes Show Compare At Price in the Desktop and Mobile sections of the app."
                            }
                        ],
                        active:false
                    },
                    {
                        name:'MobSettings',
                        faqsHead:[
                            {
                                question:" Is EZ Cart & Checkout Sticky compatible with upsell apps?",
                                answer:"No, EZ Cart & Checkout Sticky Button is incompatible with most upsell apps."
                            }
                        ],
                        active:false
                    },
                    {
                        name:'SocialSharing',
                        faqsHead:[
                            {
                                question:" How does social sharing work?",
                                answer:"If the visitors love the product, the can easily share it with their circle by clicking one of the social sharing icons. The app will ask them to add a personalized message to go along with the link and picture of the product."
                            }
                        ],
                        active:false
                    }
                ],
                StickyStep:'General Settings'
            }
        },
        methods: {
            toggleRightBar: function(){
                this.rightBar = !this.rightBar;
                this.showFourth= true;
                this.showThird = false;
            },
            closeBar: function(){
                this.rightBar=false;
                this.showFirst=false;
                this.showSecond=false;
                this.showThird=false;
                this.showFourth=false;
            },
            addTask: function(){
                this.userTasks.push({
                    taskTitle: '',
                    taskDetails: ''
                });
            },
            addNotes: function(){
                this.userNotes.push({
                    noteTitle: '',
                });
            },
            showRightBar1: function(){
                this.rightBar = true;
                this.showFirst=true;
                this.showSecond=false;
                this.showThird=false;
                this.showFourth=false;
            },
            showRightBar2: function(){
                this.rightBar = true;
                this.showSecond=true;
                this.showFirst=false;
                this.showThird=false;
                this.showFourth=false;
            },
            showRightBar3: function(){
                this.showThird=true;
                this.rightBar = true;
                this.showSecond=false;
                this.showFirst=false;
                this.showFourth=false;
            },
            showRightBar4: function(){
                this.showFourth=true;
                this.rightBar = true;
                this.showSecond=false;
                this.showFirst=false;
                this.showThird=false;
            },

            removeActiveSteps: function(){
                for(var i=0; i<this.stepsListed.length; i++){
                    this.stepsListed[i].active = false;
                }
            },
            removeActiveFaqs: function(){
                for(var i=0; i<this.faqsListed.length; i++){
                    this.faqsListed[i].active = false;
                }
            },

            stepsCheckRoute: function () {
                if(this.$router.currentRoute.path == '/listing'){
                    this.removeActiveSteps();
                    this.stepsListed[0].active = true;
                }else if(this.$router.currentRoute.path == '/bar'){
                    this.removeActiveSteps();
                    if(this.StickyStep=='General Settings'){
                        this.stepsListed[1].active = true;
                    }else if(this.StickyStep=='Desktop Settings'){
                        this.stepsListed[2].active = true;
                    }else if(this.StickyStep=='Mobile Settings'){
                        this.stepsListed[3].active = true;
                    }else if(this.StickyStep=='Social Sharing Settings'){
                        this.stepsListed[4].active = true;
                    }
                }
            },
            faqsCheckRoute: function () {
                if(this.$router.currentRoute.path == '/listing'){
                    this.removeActiveFaqs();
                    this.faqsListed[0].active = true;
                }else if(this.$router.currentRoute.path == '/bar'){
                    this.removeActiveFaqs();
                    if(this.StickyStep=='General Settings'){
                        this.faqsListed[1].active = true;
                    }else if(this.StickyStep=='Desktop Settings'){
                        this.faqsListed[2].active = true;
                    }else if(this.StickyStep=='Mobile Settings'){
                        this.faqsListed[3].active = true;
                    }else if(this.StickyStep=='Social Sharing Settings'){
                        this.faqsListed[4].active = true;
                    }
                }
            }
        },
        mounted(){

        },
        created(){
            this.stepsCheckRoute();
            this.faqsCheckRoute();
            this.$root.$on('StickyMsgData', (e) => {
                this.StickyStep= e;
                this.stepsCheckRoute();
                this.faqsCheckRoute();
            });
        },
        watch: {
            '$route' (to,from){
                this.stepsCheckRoute();
                this.faqsCheckRoute();
            }
        }
    }
</script>