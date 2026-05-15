const wrapper = document.querySelector(".sliderWrapper");
const menuItems = document.querySelectorAll(".menuItem");

const services = [
    {
        id: 1,
        title: "GENERAL HEALTH CARE",
        price: "RM50",
        img: "./img/general.jpg",
        desc: "A comprehensive consultation with our general practitioners to address your everyday health concerns."
    },
    {
        id: 2,
        title: "DENTAL CLINIC SERVICES",
        price: "RM80",
        img: "./img/dental.jpg",
        desc: "Professional dental care including scaling, polishing, and expert consultations for a brighter smile."
    },
    {
        id: 3,
        title: "EXPERT HEART CARE",
        price: "RM150",
        img: "./img/cardiology.png",
        desc: "Advanced cardiac screenings and consultations with our heart specialists to keep you healthy."
    },
    {
        id: 4,
        title: "CHILD HEALTH SPECIALISTS",
        price: "RM70",
        img: "./img/pediatric.png",
        desc: "Compassionate pediatric care focused on the growth and development of your little ones."
    },
    {
        id: 5,
        title: "VISION EYE CARE",
        price: "RM60",
        img: "./img/eye_care.jpg",
        desc: "Detailed eye examinations and vision support to ensure you see the world clearly."
    },
];

let chosenService = services[0];

const currentProductImg = document.querySelector(".productImg");
const currentProductTitle = document.querySelector(".productTitle");
const currentProductPrice = document.querySelector(".productPrice");
const currentProductDesc = document.querySelector(".productDesc");

menuItems.forEach((item, index) => {
    item.addEventListener("click", () => {
        // Change the slide
        wrapper.style.transform = `translateX(${-100 * index}vw)`;

        // Update chosen service data
        chosenService = services[index];

        // Update Product Section Content
        currentProductTitle.textContent = chosenService.title;
        currentProductPrice.textContent = chosenService.price;
        currentProductImg.src = chosenService.img;
        currentProductDesc.textContent = chosenService.desc;
    });
});

// Handling the Time Slot Selection
const timeSlots = document.querySelectorAll(".size");
timeSlots.forEach((slot) => {
    slot.addEventListener("click", () => {
        timeSlots.forEach((s) => {
            s.style.backgroundColor = "transparent";
            s.style.color = "black";
        });
        slot.style.backgroundColor = "#1a2a40";
        slot.style.color = "white";
    });
});

// Modal Pop-up for Booking
const bookBtn = document.querySelector(".productButton");
const closeBtn = document.querySelector(".close");
const paymentModal = document.querySelector(".payment");

bookBtn.addEventListener("click", () => {
    paymentModal.style.display = "flex";
});

closeBtn.addEventListener("click", () => {
    paymentModal.style.display = "none";
});