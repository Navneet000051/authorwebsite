


<!-- FOOTER -->
<footer class="text-white py-5" style="background:black;">
    <div class="container">

        <div class="row">

            <div class="col-lg-3 mb-4">
                <h3 class="authheader">Gitika</h3>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h5>About</h5>
                <a href="about.php" class="text-white text-decoration-underline d-block mt-2">My Story</a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h5>Shop</h5>
                      <?php
$currentPage = basename($_SERVER['PHP_SELF']);
    if ($currentPage == "about.php"): ?>
                <a href="index.php#purchasebook" class="text-white text-decoration-underline d-block mt-2">Books</a>
                 <?php else: ?>
                <a href="#purchasebook" class="text-white text-decoration-underline d-block mt-2">Books</a>
                <?php endif; ?>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h5>Connect</h5>
                <a href="#" class="text-white text-decoration-underline d-block mt-2">Contact</a>
                <a href="https://www.amazon.in/The-Unscripted/dp/B0CCPBBQTF" target="_blank" class="text-white text-decoration-underline d-block mt-2">Podcast</a>
            </div>

            <div class="col-lg-3 text-center text-lg-end mt-4 mt-lg-0">
                <a href="https://www.instagram.com/gitika.verma.501?igsh=MWx2MzNmbjVieWplbg==" target="_blank"><i class="bi bi-instagram text-white mx-2 fs-4"></i></a>
                <a href=" https://www.facebook.com/share/17v1ddsVX8/" target="_blank"><i class="bi bi-facebook text-white mx-2 fs-4"></i></a>
                <a href="https://youtube.com/@awalkwithgitika2252?si=zJtXFK3rIXYY8kmd" target="_blank"><i class="bi bi-youtube text-white mx-2 fs-4"></i></a>
                <a href="https://x.com/gitikaverma2003" target="_blank"><i class="bi bi-twitter text-white mx-2 fs-4"></i></a>
                <a href=" https://www.linkedin.com/in/gitika-verma-2003m?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"><i class="bi bi-linkedin text-white mx-2 fs-4"></i></a>
            </div>

        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-MXe5EK5gyK+fbhwQy/dukwz9fw71HZcsM4KsyDBDTvMyjymkiO0M5qqU0lF4vqLI4VnKf1+DIKf1GM6RFkO8PA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
document.addEventListener("click", function (event) {

    const mobileMenu = document.getElementById("mobileMenu");

    // OPEN menu
    if (event.target.closest("#openMenu")) {
        mobileMenu.style.display = "block";
        document.body.style.overflow = "hidden";
    }

    // CLOSE menu
    if (event.target.closest("#closeMenu")) {
        mobileMenu.style.display = "none";
        document.body.style.overflow = "auto";
    }

});
</script>
<script>
const carousel = document.getElementById("journalCarousel");
let index = 0;
let autoSlide;

// Get slide width dynamically
function slideWidth() {
    return document.querySelector(".journal-item").offsetWidth + 40;
}

// Duplicate slides ONLY once
if (!carousel.dataset.cloned) {
    carousel.innerHTML += carousel.innerHTML; 
    carousel.dataset.cloned = "true";
}

// Total slides (after duplication)
const totalSlides = carousel.children.length;

// Smooth movement
function updateCarousel() {
    carousel.style.transition = "transform 0.4s ease";
    carousel.style.transform = `translateX(-${index * slideWidth()}px)`;
}

// Reset instantly when reaching duplicate end
function checkLoop() {
    if (index >= totalSlides / 2) {
        index = 0;
        carousel.style.transition = "none";
        carousel.style.transform = `translateX(0px)`;
    }
    if (index < 0) {
        index = totalSlides / 2 - 1;
        carousel.style.transition = "none";
        carousel.style.transform = `translateX(-${index * slideWidth()}px)`;
    }
}

// Navigation buttons
document.getElementById("nextSlide").onclick = () => {
    index++;
    updateCarousel();
    setTimeout(checkLoop, 410);
};

document.getElementById("prevSlide").onclick = () => {
    index--;
    updateCarousel();
    setTimeout(checkLoop, 410);
};

// Autoplay
function startAutoSlide() {
    autoSlide = setInterval(() => {
        index++;
        updateCarousel();
        setTimeout(checkLoop, 410);
    }, 2500);
}

function stopAutoSlide() {
    clearInterval(autoSlide);
}

// Swipe logic
let startX = 0;
carousel.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
    stopAutoSlide();
});

carousel.addEventListener("touchend", (e) => {
    let endX = e.changedTouches[0].clientX;

    if (endX < startX - 50) index++;
    if (endX > startX + 50) index--;

    updateCarousel();
    setTimeout(checkLoop, 410);
    startAutoSlide();
});

carousel.addEventListener("mouseenter", stopAutoSlide);
carousel.addEventListener("mouseleave", startAutoSlide);

// START autoplay
startAutoSlide();
</script>

</body>
</html>