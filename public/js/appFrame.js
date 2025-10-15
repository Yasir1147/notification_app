function inIframe() {
    try {
        return window.self !== window.top;
    }
    catch (e) {
        return true;
    }
}

if (inIframe()) {
    var links = document.querySelector('.links');
    links.style.display = "block";
} else {
    var loading = document.querySelector('.loading');
    loading.style.display = "block";
}

if (appCredentials.shopOrigin != 'https://') {
    ShopifyApp.init(appCredentials);
}

var div = document.querySelector("#counter");
if (div != null) {
	var redirect = setInterval(function () {
		var count = div.textContent * 1 - 1;

		if (count <= 0) {
			window.location.replace(appCredentials.landingPage);
			clearInterval(redirect);
		} else {
			div.textContent = count;
		}
	}, 1000);
}