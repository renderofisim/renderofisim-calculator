/*
==========================================
Render Ofisim Calculator PRO v4
==========================================
*/

document.addEventListener("DOMContentLoaded", function () {

    "use strict";

    /* ==========================================
       ELEMENTS
    ========================================== */

    const projectCards = document.querySelectorAll(".rofc-project-card");
    const deliveryButtons = document.querySelectorAll(".rofc-delivery-btn");

    const areaSlider = document.getElementById("rofcArea");
    const imageSlider = document.getElementById("rofcImages");

    const areaValue = document.getElementById("rofcAreaValue");
    const imageValue = document.getElementById("rofcImageValue");

    const summaryProject = document.getElementById("summaryProject");
    const summaryArea = document.getElementById("summaryArea");
    const summaryImages = document.getElementById("summaryImages");
    const summaryDelivery = document.getElementById("summaryDelivery");

    const totalPrice = document.getElementById("rofcTotalPrice");
    const whatsappButton = document.getElementById("rofcWhatsapp");

    /* Hidden Inputs */

    const projectInput = document.getElementById("rofcProject");
    const projectNameInput = document.getElementById("rofcProjectName");
    const projectMultiplierInput = document.getElementById("rofcProjectMultiplier");

    const deliveryInput = document.getElementById("rofcDelivery");
    const deliveryNameInput = document.getElementById("rofcDeliveryName");
    const deliveryMultiplierInput = document.getElementById("rofcDeliveryMultiplier");

    /* ==========================================
       BASE PRICES
    ========================================== */

    const BASE_PRICE_PER_M2 = 20;
    const BASE_PRICE_PER_IMAGE = 750;

    /* ==========================================
       FORMAT NUMBER
    ========================================== */

    function formatPrice(number){

        return Number(number).toLocaleString("tr-TR");

    }

    /* ==========================================
       UPDATE SLIDER VALUES
    ========================================== */

    function updateSliderTexts(){

        areaValue.textContent = areaSlider.value;

        imageValue.textContent = imageSlider.value;

        summaryArea.textContent = areaSlider.value;

        summaryImages.textContent = imageSlider.value;

    }
    /* ==========================================
       CALCULATE PRICE
    ========================================== */

    function calculatePrice() {

        const area = Number(areaSlider.value);
        const images = Number(imageSlider.value);

        const projectMultiplier = Number(projectMultiplierInput.value);
        const deliveryMultiplier = Number(deliveryMultiplierInput.value);

        let total = 0;

        // m² fiyatı
        total += area * BASE_PRICE_PER_M2;

        // Render görsel fiyatı
        total += images * BASE_PRICE_PER_IMAGE;

        // Proje tipi katsayısı
        total *= projectMultiplier;

        // Teslim süresi katsayısı
        total *= deliveryMultiplier;

        total = Math.round(total);

        totalPrice.textContent = formatPrice(total);

        totalPrice.classList.add("rofc-price-update");

        setTimeout(function () {
            totalPrice.classList.remove("rofc-price-update");
        }, 200);

        updateWhatsapp(total);

    }

    /* ==========================================
       PROJECT SELECTION
    ========================================== */

    projectCards.forEach(function(card){

        card.addEventListener("click", function(){

            projectCards.forEach(function(item){
                item.classList.remove("active");
            });

            this.classList.add("active");

            projectInput.value = this.dataset.project;
            projectNameInput.value = this.dataset.name;
            projectMultiplierInput.value = this.dataset.price;

            summaryProject.textContent = this.dataset.name;

            calculatePrice();

        });

    });

    /* ==========================================
       DELIVERY SELECTION
    ========================================== */

    deliveryButtons.forEach(function(button){

        button.addEventListener("click", function(){

            deliveryButtons.forEach(function(item){
                item.classList.remove("active");
            });

            this.classList.add("active");

            deliveryInput.value = this.dataset.delivery;
            deliveryNameInput.value = this.dataset.name;
            deliveryMultiplierInput.value = this.dataset.multiplier;

            summaryDelivery.textContent = this.dataset.name;

            calculatePrice();

        });

    });
        /* ==========================================
       SLIDER EVENTS
    ========================================== */

    areaSlider.addEventListener("input", function(){

        updateSliderTexts();

        calculatePrice();

    });

    imageSlider.addEventListener("input", function(){

        updateSliderTexts();

        calculatePrice();

    });

    /* ==========================================
       WHATSAPP MESSAGE
    ========================================== */

    function updateWhatsapp(total){

        const message = `Merhaba,

Render Ofisim üzerinden fiyat hesapladım.

Proje Türü: ${projectNameInput.value}

Alan: ${areaSlider.value} m²

Görsel Sayısı: ${imageSlider.value}

Teslim Süresi: ${deliveryNameInput.value}

Toplam Teklif: ₺${formatPrice(total)}

Detaylı bilgi almak istiyorum.`;

        const phone = "905439173196";

        whatsappButton.href =
            "https://wa.me/" +
            phone +
            "?text=" +
            encodeURIComponent(message);

    }

    /* ==========================================
       INITIALIZE
    ========================================== */

    updateSliderTexts();

    calculatePrice();
        /* ==========================================
       SAFETY CHECKS
    ========================================== */

    if (!areaSlider || !imageSlider) {

        console.warn("Render Ofisim Calculator: Slider elements not found.");

        return;

    }

    /* ==========================================
       DEBUG MODE
       (false = Production)
    ========================================== */

    const DEBUG = false;

    if (DEBUG) {

        console.log("Render Ofisim Calculator PRO Loaded");

    }

});