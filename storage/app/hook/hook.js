import j from "jquery";
import moment from "moment-timezone";
import  "./animate.js";
import Helper from "./Helper";


window.$ = j;

window.moment = moment;


class SalesPopup {

    constructor(config, timeConfig) {
        this.settings = config;
        this.timeConfig = timeConfig;
        this.myinterval = '';
        this.base = Helper.getBaseURL();
        this.productHref = window.location.href;
        this.windowWidth = $(window).width();
        var desktopMobileSettings = {};
        if (this.windowWidth > 1024) {

            this.desktopMobileSettings = {
                'enablePopup': true,
                'deskTabPos': true,
                'deskTabAnimi':true
            }

        } else if (this.windowWidth <= 1024) {
            this.desktopMobileSettings = {
                'enablePopup': this.timeConfig.mobileEnableVal,
                'mobPos': true,
                'mobAnimi':true
            }
        }
    }

    boot(param) {
        self = this;
        if (self.desktopMobileSettings.enablePopup) {
            console.log('param: ', param);

            self.buildPopup(param);
        }
    }

    buildPopup(index) {
        $('<audio id="popupSound"><source src="https://k007.kiwi6.com/hotlink/d2eypj47jf/to-the-point.mp3" type="audio/ogg"><source src="https://k007.kiwi6.com/hotlink/d2eypj47jf/to-the-point.mp3" type="audio/mpeg"><source src="notify.wav" type="audio/wav"></audio>').appendTo('body');
        self = this;

        var templates =
            '<div class="popup">'+
            '<div class="card">'+
            '<div class="user-card">'+
            '<a target="_blank" href="'+self.parseJson(this.settings[index].details).productUrl+'">'+
            '<a target="_blank" href="'+self.parseJson(this.settings[index].details).productUrl+'"><img src="'+self.parseJson(this.settings[index].details).imageUrl+'"></a>' +
            '</div>'+
            '<div class="general popupbkup">' +
            '<span class="close"></span>' +
            '<p>'+self.parseJson(this.settings[index].details).selesPopupData+'</p>'+
            '<span class="time">' + self.parseJson(this.settings[index].details).timeAgo + '</span>' +
            '</div>' +
            '</div>' +
            '</div>' +
            $("body").find('.popup').remove();
        self.popup = $(templates).appendTo('body').hide();
        self.applyStyles(index);
    }


    applyStyles(index) {
        self = this;
        var popup_style = self.parseJson(this.settings[index].details);
        $(self.popup).find('.popupbkup').css({'background': popup_style.popupBackgroundColorValue.hex});
        $(self.popup).find('.popupbkup p a').css({'color':popup_style.textColorValue.hex});
        $(self.popup).find('.time').css({'color':popup_style.timeStampColorValue.hex});
        if (self.timeConfig.showCloseButton) {
            $(self.popup).find('.close').html('<i class="fa fa-window-close"  onclick="stop(this)"  aria-hidden="true"></i>');
        }
        self.setPosition();
        self.bindEvents();
    }
    setAnimation(){

        self = this;

        //self.popup.animate("shake");

        // self.popup.effect('shake',options, 500);
        //self.popup.shake();
        if (self.desktopMobileSettings.deskTabAnimi){

            //   $(self.popup).addClass(self.timeConfig.animiDeskTabVal);
        }else{
            // $(self.popup).addClass(self.timeConfig.animiMobileVal);
        }
    }
    setPosition() {
        let positionSettings;
        if (self.desktopMobileSettings.deskTabPos){
            if (self.timeConfig.posDeskTabVal == 'right') {
                positionSettings = {
                    'position': 'fixed',
                    'top': 'calc(100vh - 22%)',
                    'right': '0%',

                };
            }
            if (self.timeConfig.posDeskTabVal == 'left' || self.timeConfig.posDeskTabVal == '') {
                positionSettings = {
                    'position': 'fixed',
                    'top': 'calc(100vh - 22%)',
                    'left': '0%',
                };

            }
        }
        if (self.desktopMobileSettings.mobPos) {
            if (self.timeConfig.posMobileVal == 'right') {
                positionSettings = {
                    'position': 'fixed',
                    'top': 'calc(100vh - 22%)',
                    'right': '0%',
                };
            }
            if (self.timeConfig.posMobileVal == 'left' || self.timeConfig.posMobileVal == '') {
                positionSettings = {
                    'position': 'fixed',
                    'top': 'calc(100vh - 22%)',
                    'left': '0%',
                };
            }
        }
        $(self.popup).css(positionSettings);
    }
    parseJson(val) {
        return window.JSON.parse(val);
    }
    bindEvents() {
        self = this;
        // button submittion
        $(self.popup).on('click','.fa-window-close ', function (e) {
            // clearInterval(self.myinterval);
            self.popup.hide();
        });
        $(self.popup).find('a').click(function(event){
            self.hitImpression();
        });
    }
    hitView(){

        var self = this;
        var url = self.base+'/hit-view';
        self.jax(url).then(function (resp) {
            console.log(resp);
        });
    }
    hitImpression(){

        self = this;
        var url = self.base+'/hit-imper';
        self.jax(url).then(function (resp) {
            console.log(resp);
        });
    }
    jax(url, respType) {
        console.log(url);

        return new Promise(function (resolve, reject) {
            let ajax = new XMLHttpRequest();
            ajax.open("GET", url, true);
            ajax.responseType = 'json';
            ajax.onload = function () {
                if (ajax.status == 200) {
                    resolve(ajax.response);
                } else {
                    reject(Error(ajax.statusText));
                }
            };
            ajax.onerror = function () {
                reject(Error("Network Error"));
            };

            ajax.send();
        });
    }

    popupConfig(time_config) {
        self = this;
        let numPopup = $(this.settings).length;
        let start = time_config.firstNotificationDelayVal;
        let counter = 0;
        let hidePoupTime = 0;
        let maxNotificationPerPage = 0;
        let popupIteration = 0;
        let interval = null;
        interval = setInterval(function () {
            counter++;
            console.log(counter, start, hidePoupTime, numPopup, popupIteration);
            if (counter == start) {
                (popupIteration < numPopup) ? '' : popupIteration = 0;
                // Max Notification per page
                self.boot(popupIteration);
                self.popup.show(time_config.animiDeskTabVal);
                $('#popupSound')[0].play();
                self.hitView();
                popupIteration++;
                maxNotificationPerPage++;
                hidePoupTime = counter + parseInt(time_config.notDurationValue);
                console.log("Hide Poup Time = " + hidePoupTime);
            } else if (counter == hidePoupTime) {
                self.popup.fadeOut(1000);
                $("body").find('#popupSound').remove();
                // Notification Durations time after each
                (maxNotificationPerPage==time_config.maxNotificationVal) ? clearInterval(interval) :console.log("Not close");
                start = parseInt(counter+3);
                console.log("Show Poup Time=" + start);

                if(!time_config.repeatNotificaon && popupIteration >= numPopup)
                    clearInterval(interval);

            }

        }, 1000);
    }
}


if (window.sales_popup != undefined && window.sales_popup.length > 0) {

    window.ideaPopup = new SalesPopup(window.sales_popup,window.sales_time_sett);
    $(window).bind("load", function () {
        window.ideaPopup.popupConfig(window.sales_time_sett)
    });
}
