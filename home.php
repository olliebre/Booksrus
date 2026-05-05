function toggleDropdown(id) {
    document.getElementById(id).classList.toggle('show');
}

window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");

        for (var i = 0; i < dropdowns.length; i++) {
            dropdowns[i].classList.remove('show');
        }
    }
};

function loadGenres() {
    let audience = document.getElementById("audience").value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "get_genres.php?audience=" + encodeURIComponent(audience), true);

    xhr.onload = function() {
        document.getElementById("genre").innerHTML = this.responseText;
        document.getElementById("ajaxBooks").innerHTML = "";
    };

    xhr.send();
}


function loadBooks() {
    let audience = document.getElementById("audience").value;
    let genre = document.getElementById("genre").value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "get_books.php?audience=" + audience + "&genre=" + encodeURIComponent(genre), true);

    xhr.onload = function() {
        document.getElementById("ajaxBooks").innerHTML = this.responseText;
    };

    xhr.send();
}


document.addEventListener("DOMContentLoaded", function () {

    const nameInput = document.querySelector('input[name="name"]');
    const phoneInput = document.querySelector('input[name="phone"]');
    const emailInput = document.querySelector('input[name="email"]');

    if (nameInput) {
        nameInput.addEventListener('input', function() {
            let valid = /^[a-zA-Z ]+$/.test(this.value);
            document.getElementById("nameError").textContent =
                valid ? "" : "Name must contain only letters";
        });
    }

    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            let valid = /^[0-9]{0,10}$/.test(this.value);
            document.getElementById("phoneError").textContent =
                valid ? "" : "Phone must be numbers only (max 10 digits)";
        });
    }

    if (emailInput) {
        emailInput.addEventListener('input', function() {
            let valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
            document.getElementById("emailError").textContent =
                valid ? "" : "Invalid email format";
        });
    }

});

let lastScrollTop = 0;

window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");

    if (!navbar) return;

    let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > lastScrollTop && currentScroll > 80) {
        navbar.style.top = "-100px";
    } else {
        navbar.style.top = "0";
    }

    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
});

function searchBooks() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let books = document.querySelectorAll(".book-card");
    let container = document.querySelector(".book-container");

    let sections = document.querySelectorAll(".section-title");
    let ajaxBox = document.querySelector(".ajax-box");

    // If search is empty → restore page
    if (input === "") {
        sections.forEach(s => s.style.display = "block");
        if (ajaxBox) ajaxBox.style.display = "block";

        books.forEach(book => {
            book.style.display = "block";
            container.appendChild(book); // reset order
        });

        return;
    }

    // Hide sections + dropdown
    sections.forEach(s => s.style.display = "none");
    if (ajaxBox) ajaxBox.style.display = "none";

    let matched = [];
    let notMatched = [];

    books.forEach(function(book) {
        let title = book.getAttribute("data-title").toLowerCase();

        if (title.includes(input)) {
            book.style.display = "block";
            matched.push(book);
        } else {
            book.style.display = "none";
            notMatched.push(book);
        }
    });

    // Move matched books to top
    matched.forEach(book => container.prepend(book));
}