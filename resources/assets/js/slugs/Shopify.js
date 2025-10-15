class Shopify
{
    constructor(){
        this.sh = ShopifyApp;
    }
    buildPopup(methods, breadcrumb){
        var self = this;
        self.sh.ready(function(){
            self.sh.Bar.initialize({
                buttons: {
                    secondary: [
                        {
                            label: 'Support',
                            type: 'dropdown',
                            style: 'danger',
                            links: [
                                {
                                    label: "Theme Modification",
                                    callback: function () {
                                        self.sh.Modal.open({
                                            src: window.appBase + '/theme-injection',
                                            title: 'Theme Modification',
                                            width: 'large',
                                            height: 600,
                                            buttons: {
                                                primary: {
                                                    label: "Close", callback: function (label) {
                                                        self.sh.Modal.close();
                                                    }
                                                }
                                            }
                                        });
                                    }
                                }
                            ]
                        },
                        {
                            label   : 'Actions',
                            type    : 'dropdown',
                            id : 'aaaa',
                            links   : [
                                {
                                    label       : "Clean Uninstall",
                                    callback    : function(){
                                        self.sh.Modal.confirm("Are you sure you want to continue ?", function(result){
                                            if(result){
                                                self.cleanUninstall();
                                            }
                                        });
                                    }
                                }
                            ]
                        }
                    ],
                },
                title: breadcrumb,
                icon: window.appBase + '/images/favicon.png'
            });
        });
    }
    cleanUninstall(){
        var self = this;
        self.sh.Bar.loadingOn();
        $('<div class="cloak"></div>').appendTo('body').hide().fadeIn('fast', function(){
            axios.patch('/clean-uninstall.json', []).then(function(response){
                self.sh.Bar.loadingOff();
                self.sh.Modal.alert("Uninstalled successfully.", function(result){
                    self.sh.redirect("/apps");
                });

            });
        })

    }

}

export default Shopify;