<?php include 'layout/header.php'; ?>
<style>
.journal-carousel-wrapper {
    overflow: hidden;
    position: relative;
}

.journal-carousel {
    display: flex;
    gap: 40px;
    transition: transform 0.4s ease;
}

.journal-item {
    min-width: 350px;
    max-width: 350px;
    flex-shrink: 0;
}

.video-frame {
    width: 100%;
    height: 220px;
    border-radius: 8px;
}

.arrow-btn {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: #000;
}

@media(max-width: 600px) {
    .journal-item {
        min-width: 280px;
        max-width: 280px;
    }

    .video-frame {
        height: 180px;
    }
}
</style>

<!-- HERO -->
<section class="hero-section" style="background-image:url('assets/authordetails/sliderimg.png');">
</section>


<!-- BOOK SECTION -->
<section class="py-5" id="purchasebook" style="background-image:url('assets/authordetails/coverbackground.webp'); 
           background-size:cover; background-position:center;">
    <div class="container py-5">

        <div class="row align-items-center justify-content-center text-center text-lg-start">

            <div class="col-lg-3 col-sm-12 mb-4 section-text text-justify">
                <h2 style="font-size: 38px;">Between Dreams and Heartbeats</h2>

                <p>
                    Between Dreams and Heartbeats is Gitika Verma’s debut novel that transcends the idea of a love
                    story. It is a poignant exploration of love interrupted by life, and the courage it takes to begin
                    again. The story follows Aanya and Aarav, whose perfect relationship shatters unexpectedly, only to
                    be reunited years later in a corporate office in Gurgaon. With tender realism and poetic grace, this
                    novel touches on heartbreak, forgiveness, healing, and second chances.

                </p>
                <div class="row">
                    <div class="col-6"> <a href="https://www.amazon.in/dp/B0FK3DYWKZ"
                    class="btn btn-dark px-4 py-2 mt-2" target="_blank">Amazon</a></div>
                    <div class="col-6"> <a href="https://www.amazon.in/Between-Dreams-Heartbeats-Gitika-Verma-ebook/dp/B0G1TKFR7K/ref=tmm_kin_swatch_0"
                    class="btn btn-dark px-4 py-2 mt-2" target="_blank">KDP</a></div>
                    <div class="col-6"> <a href="https://www.flipkart.com/between-dreams-heartbeats/p/itm231ba18e8f211?pid=9789371202213"
                    class="btn btn-dark px-4 py-2 mt-2" target="_blank">Flipkart </a></div>
                    <div class="col-6"> <a href="https://books.google.co.in/books/about?id=xIxoEQAAQBAJ&redir_esc=y"
                    class="btn btn-dark px-4 py-2 mt-2" target="_blank">Playbook </a></div>
                </div>

               

               
<!-- 
                <a href="https://www.amazon.in/dp/B0FK3DYWKZ"
                    class="btn btn-dark px-4 py-2 mt-2" target="_blank">Buy On Amazon</a> -->
            </div>

            <div class="col-lg-4 col-sm-12 text-center">
                <img src="assets/authordetails/between-dreams-and-heartbeats-book-cover.jpg" class="img-fluid shadow"
                    style="max-height: 550px;">
            </div>
            <div class="col-lg-1"></div>
        </div>
    </div>
</section>


<!-- MY STORY -->
<section class="py-5" style="background-color:#f5f2ef;">
    <div class="container py-5">

        <div class="row align-items-center justify-content-center">

            <div class="col-lg-5 col-md-6 text-center mb-4">
                <img src="assets/authordetails/authorstory.jpeg" class="img-fluid" style="max-height:550px;">
            </div>

            <div class="col-lg-6 col-md-6 section-text text-justify">
                <h1 class="fw-semibold">My Story</h1>

                <p style="font-size: 17px; margin-top: 15px; line-height: 1.7; ">
                    Gitika Verma is a journalist-turned-author with over 15 years of experience at premier news
                    organizations like The Times of India, NDTV, and Zee News. From covering breaking news to stories
                    of human resilience in disaster zones, Gitika has always brought honesty and empathy to her
                    storytelling. Today, she channels that same passion into her fiction writing.
                    <br><br>
                    Gitika also hosts The Unscripted podcast, where she shares authentic conversations on life,
                    creativity, and mindfulness. She writes a reflective blog called
                    <strong>A Walk with Gitika</strong> and is the founder of <strong>Plant Shui</strong>, a mindful
                    green
                    lifestyle brand dedicated to bringing calm and wellness through indoor gardening.
                </p>

                <a href="about.php" class="btn btn-dark px-4 py-2 mt-3">Read More</a>
            </div>

        </div>
    </div>
</section>


<!-- CURRENTLY WORKING ON -->
<section class="py-5" id="blog">
    <div class="container text-center">

        <h2 class="fw-semibold mb-5" style="font-size: 38px;">Currently Working On</h2>

        <div class="row justify-content-center">

            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 mb-5 section-text">
                <img src="assets/authordetails/blog1.png" class="img-fluid mb-3 blog-img">
                <h4>Standing in Line, Watching India Leave !</h4>
                <p>I went to the VFS office today in Delhi, that’s the place where you submit all your visa documents if
                    you're dreaming of international skies (or just visiting your kid who now says “zee” instead of
                    “zed”)...</p>
                <a href="https://walkwithgitika.wordpress.com/2025/06/26/standing-in-line-watching-india-leave/"
                    target="_blank" class="btn btn-dark">Read More</a>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 mb-5 section-text">
                <img src="assets/authordetails/blog2.png" class="img-fluid mb-3 blog-img">
                <h4>Fur-tunately, We Have Bigger Problems… But Let’s Protest Anyway</h4>

                <p>I’ve been a dog parent my whole life.
                    From the scruffy indie pup who followed me home one rainy day, and I argued with mom to keep give
                    him shelter, to the senior labrador who would rest his head on my lap...</p>
                <a href="https://walkwithgitika.wordpress.com/2025/08/14/why-delhis-stray-dog-protests-miss-the-point-a-dog-lovers-sarcastic-reality-check/"
                    class="btn btn-dark">Read More</a>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 mb-5 section-text">
                <img src="assets/authordetails/blog4.webp" class="img-fluid mb-3 blog-img">
                <h4>Hot Dogs Are Stealing My Life !<br />(And I’m Still Eating Them)</h4>
                <p>So I just read something that shook me more than my weighing scale last Sunday.

                    A study says one hot dog can cut 36 minutes off your life. <br />Thirty-six. Minutes. Gone.

                    Just like that...</p>
                <a href="https://walkwithgitika.wordpress.com/2025/07/14/hot-dogs-are-stealing-my-life/"
                    class="btn btn-dark">Read More</a>
            </div>

        </div>
    </div>
</section>
<section class="py-5" id="journal" style="background:#efedec;">
    <div class="container">

        <h2 class="fw-bold mb-4" style="font-size: 42px;">Notes from my journal</h2>
        <p class="text-muted">Featured Videos</p>

        <!-- Arrows -->
        <div class="d-flex justify-content-end mb-2">
            <button class="arrow-btn me-3" id="prevSlide">⟨</button>
            <button class="arrow-btn" id="nextSlide">⟩</button>
        </div>

        <div class="journal-carousel-wrapper pt-2">
            <div class="journal-carousel" id="journalCarousel">

                <!-- VIDEO 1 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/iyXA3PcUn5I"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India ki khoj</h4>
                    <p class="text-muted text-align-justify">India 24x7 takes news beyond reporting. We bring
                        perspective to every issue and how it affects and impacts your life....</p>
                </div>

                <!-- VIDEO 2 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/4Z7u0HWH0Vc"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India ki khoj part 2</h4>
                    <p class="text-muted">To cut the morass of market, the channel aims to serve family entertainment,
                        healthy viewing and distinctive news....</p>
                </div>

                <!-- VIDEO 3 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/yW0sbU6haks"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">Kairana, a place which has music on its air</h4>
                    <p class="text-muted">Watch complete news story of India Ki Khoj about Kairana, a place which has
                        music on its air..</p>
                </div>

                <!-- VIDEO 4 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/HUZrlgz54DQ"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India Ki Khoj</h4>
                    <p class="text-muted">To cut the morass of market, the channel aims to serve family entertainment,
                        healthy viewing and distinctive news to upgrade its viewers to....</p>
                </div>

                <!-- VIDEO 5 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/qEGo0Tw1JrE"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India Ki Khoj</h4>
                    <p class="text-muted">Check out all the top, latest and important news updates in our segment, India
                        Ki Khoj.

                        To cut the morass of market, the channel aims to serve....</p>
                </div>

                <!-- VIDEO 6 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/ri6xoSfPYWk"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India Ki Khoj</h4>
                    <p class="text-muted">Watch India Ki Khoj to catch latest news and updates related to India and its
                        History.
                        The Journey finds out the interesting live of....</p>
                </div>

                <!-- VIDEO 7 -->
                <div class="journal-item">
                    <iframe class="video-frame" src="https://www.youtube.com/embed/32BwIBVOMvs"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                    <h4 class="mt-3">India Ki Khoj</h4>
                    <p class="text-muted">To cut the morass of market, the channel aims to serve family entertainment,
                        healthy viewing and distinctive news to upgrade its viewers to....</p>
                </div>

            </div>
        </div>

    </div>
</section>


<?php include 'layout/footer.php'; ?>
</body>

</html>