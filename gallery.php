<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>JesTravel</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- font awesome cdn -->
        <!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
        <!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer">
        <!-- fonts -->
        <link rel = "stylesheet" href = "fonts.css">
        <!-- normalize css -->
        <link rel = "stylesheet" href = "normalize.css">
        <!-- custom css -->
        <link rel = "stylesheet" href = "utility.css">
        <link rel = "stylesheet" href = "style1.css">
        <link rel = "stylesheet" href = "responsive.css">
        <script type="text/javascript" src="http://code.jquery.com/jquery-1.8.2.js"></script>
    </head>
    <body>
        <!-- header -->
        <header class = "flex header-sm">
            <div class = "container">
                <div class = "header-title">
                    <h1>Gallery</h1>
                    <h3>Not sure which is your Dream-Destination ?</h3>
                    <h3>Look at some of our popular places to visit</h3>
                </div>
            </div>
        </header>
        <!-- header -->

        <!-- gallery section -->
        <section>
        <div id = "gallery" class = "py-4">
            <div class = "container">
                <div class = "gallery-row">
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-1.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-2.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-3.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-4.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-5.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-6.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-7.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-8.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                    <div class = "gallery-item shadow">
                        <img src = "uploads/gallery/gallery-9.jpg" alt = "gallery img">
                        <span class = "zoom-icon">
                            <i class = "fas fa-search-plus"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        </section>
        <!-- end of gallery section -->

        <!-- img modal -->
        <div id = "img-modal-box">
            <div id = "img-modal">
                <button type = "button" id = "modal-close-btn" class = "flex">
                    <i class = "fas fa-times"></i>
                </button>
                <button type = "button" id = "prev-btn" class = "flex">
                    <i class = "fas fa-chevron-left"></i>
                </button>
                <button type = "button" id = "next-btn" class = "flex">
                    <i class = "fas fa-chevron-right"></i>
                </button>
                <img src = "gallery-1.jpg">
            </div>
        </div>
        <!-- end of img modal -->

        <!-- popular places section -->
        <section id = "popular" class = "py-4">
            <div class = "title-wrap">
                <span class = "sm-title">know about some cool destination</span>
                <h2 class = "lg-title">Popular Places</h2>
            </div>

            <div class = "popular-row">
                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-1.jpg" alt = "">
                    <p class="new_rates">70$</p>
                    <div>
                        <span><b style="font-size: 15px;">Eiffel Tower, Paris</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-2.jpg" alt = "">
                    <p class="new_rates">50$</p>
                    <div>
                        <span><b style="font-size: 15px;">Machu Picchu, Peru</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-3.jpg" alt = "">
                    <p class="new_rates">70$</p>
                    <div>
                        <span><b style="font-size: 15px;">Acropolis, Athens</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-4.jpg" alt = "">
                    <p class="new_rates">80$</p>
                    <div>
                        <span><b style="font-size: 15px;">Bali , Indonesia</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-5.jpg" alt = "">
                    <p class="new_rates">65$</p>
                    <div>
                        <span><b style="font-size: 15px;">Dubai, United Arab Emirates</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-6.jpg" alt = "">
                    <p class="new_rates">50$</p>
                    <div>
                        <span><b style="font-size: 15px;">Bhutan , Nepal</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-7.jpg" alt = "">
                    <p class="new_rates">65$</p>
                    <div>
                        <span><b style="font-size: 15px;">Havana , Cuba</b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>

                <div class = "popular-item shadow">
                    <img src = "uploads/popular/popular-8.jpg" alt = "">
                        <p class="new_rates">85$</p>
                    <div>
                        <span><b style="font-size: 15px;">Moskva , Russia </b></span>
                        <p style="font-size:15px"><i class = "fas fa-sun"></i>&nbsp;4 Days&nbsp;&nbsp;&nbsp;&nbsp;
                        <i class = "fas fa-moon"></i>&nbsp;3 Nights</p>
                        <ul class = "rating flex">
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star"></i></li>
                            <li><i class = "fas fa-star-half-alt"></i></li>
                            <li>&nbsp;&nbsp;&nbsp;&nbsp;400 reviews</li>
                        </ul>
                        <p class = "text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus, quia!</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of popular places section -->

        <!-- js -->
        <script src = "script1.js"></script>
        <script>
            // image modal
            const allGalleryItem = document.querySelectorAll('.gallery-item');
            const imgModalDiv = document.getElementById('img-modal-box');
            const modalCloseBtn = document.getElementById('modal-close-btn');
            const nextBtn = document.getElementById('next-btn');
            const prevBtn = document.getElementById('prev-btn');
            let imgIndex = 0;

            allGalleryItem.forEach((galleryItem) => {
                galleryItem.addEventListener('click', () => {
                    imgModalDiv.style.display = "block";
                    let imgSrc = galleryItem.querySelector('img').src;
                    imgIndex = parseInt(imgSrc.split("-")[1].substring(0, 1));
                    showImageContent(imgIndex);
                })
            });

            // next click
            nextBtn.addEventListener('click', () => {
                imgIndex++;
                if(imgIndex > allGalleryItem.length){
                    imgIndex = 1;
                }
                showImageContent(imgIndex);
            });

            // previous click
            prevBtn.addEventListener('click', () => {
                imgIndex--;
                if(imgIndex <= 0){
                    imgIndex = allGalleryItem.length;
                }
                showImageContent(imgIndex);
            });

            function showImageContent(index){
                imgModalDiv.querySelector('#img-modal img').src = `uploads/gallery/gallery-${index}.jpg`;
            }

            modalCloseBtn.addEventListener('click', () => {
                imgModalDiv.style.display = "none";
            })
        </script>
    </body>
</html>