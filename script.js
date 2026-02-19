let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

menu.onclick = () => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
};

window.onscroll = () => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
};

var swiper = new Swiper(".home-slider", {
    loop: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

var swiper = new Swiper(".reviews-slider", {
    loop: true,
    spaceBetween: 20,
    autoHeight: true,
    grabCursor: true,
    breakpoints: {
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

let loadMoreBtn = document.querySelector('.packages .load-more .btn');
let currentItem = 3;

loadMoreBtn.onclick = () => {
    let boxes = [...document.querySelectorAll('.packages .box-container .box')];
    for (var i = currentItem; i < currentItem + 3; i++) {
            boxes[i].style.display = 'inline-block';
    }
    currentItem += 3;
    if (currentItem >= boxes.length) {
        loadMoreBtn.style.display = 'none';
    }
}


// Booking form


function handleBooking(event) {
  event.preventDefault(); // Prevent form from submitting

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const travelDate = document.getElementById('travel_date').value.trim();
  const selectedPackage = document.getElementById('package').value.trim();
  const people = document.getElementById('people').value.trim();
  const message = document.getElementById('message').value.trim();
  const total = document.getElementById('total').value.trim();

  if (!name || !email || !phone || !travelDate || !selectedPackage || !people) {
    alert("Please fill all required fields.");
    return false;
  }

  document.getElementById('confirmation').style.display = 'block';
  document.getElementById('details').innerHTML = `
    <p><strong>Name:</strong> ${name}</p>
    <p><strong>Email:</strong> ${email}</p>
    <p><strong>Phone:</strong> ${phone}</p>
    <p><strong>Package:</strong> ${selectedPackage}</p>
    <p><strong>Travel Date:</strong> ${travelDate}</p>
    <p><strong>No. of People:</strong> ${people}</p>
    <p><strong>Total Price:</strong> ${total}</p>
    <p><strong>Message:</strong> ${message}</p>
  `;

  document.getElementById('bookingForm').reset();
  return false;
}

function toggleDetails() {
  const detailsDiv = document.getElementById('details');
  detailsDiv.style.display = detailsDiv.style.display === 'none' ? 'block' : 'none';
}


// script.js

function calculateTotal() {
  const packageSelect = document.getElementById("package").value;
  const people = parseInt(document.getElementById("people").value, 10) || 1;

  const prices = {
    goa: 30000,
    manali: 24500,
    rajasthan: 55000,
    kerala: 25000,
    andaman: 50000,
    north_east: 60500,
    kashmir: 23500,
    ladakh: 28000,
    ooty: 38000,
    jaipur: 29000,
    mumbai: 32000,
    panchmarhi: 40000
  };

  const total = prices[packageSelect] ? prices[packageSelect] * people : 0;
  document.getElementById("total").value = total > 0 ? `₹${total}` : "";
}

function validateForm() {
  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const selectedPackage = document.getElementById('package').value;
  const travelDate = document.getElementById('travel_date').value;

  if (!name || !email || !phone || !selectedPackage || !travelDate) {
    alert("Please fill in all required fields.");
    return false;
  }

  const phoneRegex = /^\d{10,}$/;
  if (!phoneRegex.test(phone)) {
    alert("Please enter a valid phone number (at least 10 digits).");
    return false;
  }

  return true;
}
