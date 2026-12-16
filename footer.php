

<style>
/* MAIN FOOTER */
.ekdanta-footer {
    position: relative;
    padding: 55px 0 0;
    overflow: hidden;
    background: linear-gradient(115deg,
        #260d0e 0%,
        #100d0e 50%,
        #050505 100%);
    color: #fff;
}

.ekdanta-footer:before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: repeating-linear-gradient(
        135deg,
        rgba(255,255,255,.018) 0px,
        rgba(255,255,255,.018) 2px,
        transparent 2px,
        transparent 8px
    );
}

.ekdanta-footer .container {
    position:relative;
    z-index: 1;
}

/* FOUR COLUMN LAYOUT */
.ekdanta-footer-grid {
    display: grid;
    grid-template-columns: 1.35fr 1fr 1.2fr 1.15fr;
    gap: 25px;
    padding-bottom: 40px;
}

/* COMPANY */
.ekdanta-footer-about h2 {
    color: #fff;
    font-size: 25px;
    font-weight: 800;
    margin: 0 0 13px;
    text-transform: uppercase;
}

.container small {
    color: #ef3038;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
}

.ekdanta-footer-about p {
    color: #ccc;
    font-size: 14px;
    line-height: 1.8;
    margin: 20px 0;
}

/* HEADINGS */
.ekdanta-footer-title {
    color: #fff;
    font-size: 21px;
    font-weight: 700;
    margin: 0 0 30px;
    padding-bottom: 13px;
    position: relative;
}

.ekdanta-footer-title:after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 65px;
    height: 2px;
    background: #ef3038;

}

/* LINKS */
.ekdanta-footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ekdanta-footer-links li {
    margin-bottom: 13px;
}

.ekdanta-footer-links li a {
    color: #ccc;
    font-size: 15px;
    text-decoration: none;
    transition: .3s;
    line-height: 1.6;
}

.ekdanta-footer-links li a:hover {
    color: #ef3038;
    padding-left: 5px;
}

/* PRODUCT TWO COLUMNS */
.ekdanta-footer-product-grid {
    display: grid;
    grid-template-columns: 1fr ;
    gap: 0 18px;
}

/* CONTACT */
.ekdanta-footer-contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ekdanta-footer-contact-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: #ccc;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 19px;
}

.ekdanta-footer-contact-list li i {
    color: #e5d4d5;
    font-size: 18px;
    min-width: 20px;
    margin-top: 4px;
}

.ekdanta-footer-contact-list a {
    color: #ccc;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.ekdanta-footer-contact-list a:hover {
    color: #ef3038;
}

/* SOCIAL */
.ekdanta-footer-social {
    display: flex;
    gap: 11px;
    margin-top: 25px;
}

.ekdanta-footer-social a {
    width: 43px;
    height: 43px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 17px;
    text-decoration: none;
    transition: .3s;
}

.ekdanta-footer-social a:hover {
    background: #ef3038;
    border-color: #ef3038;
    transform: translateY(-4px);
}

/* VIEW ALL */
.ekdanta-footer-view {
    color: #fff !important;
    font-weight: 700;
    border-bottom: 2px solid #ef3038;
    display: inline-block;
    padding-bottom: 3px;
}

/* BOTTOM */
.ekdanta-footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 20px 0;
    border-top: 1px solid rgba(255,255,255,.15);
    color: #bbb;
    font-size: 13px;
}

.ekdanta-footer-credit {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ekdanta-footer-credit img {
    max-width: 150px;
    height: auto;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .ekdanta-footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 35px;
    }
}

@media(max-width: 575px) {
    .ekdanta-footer {
        padding-top: 40px;
    }

    .ekdanta-footer-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .ekdanta-footer-about h2 {
        font-size: 23px;
    }

    .ekdanta-footer-title {
        margin-bottom: 22px;
    }

    .ekdanta-footer-bottom {
        flex-direction: column;
        text-align: center;
    }

    .ekdanta-footer-product-grid {
        gap: 0 10px;
    }

    .ekdanta-footer-social{
        justify-content: center;
    }
}
</style>

<!-- FOOTER -->
<footer class="ekdanta-footer">
    <div class="container">

        <div class="ekdanta-footer-grid">

            <!-- COLUMN 1: COMPANY -->
            <div class="ekdanta-footer-about">

            <small>ABOUT US</small>

                <h2>NEEK TOSS</h2>

                <p>
                    Neek Toss is committed to providing reliable and
                    high-quality industrial tools and engineering
                    solutions for diverse industrial applications.
                    We focus on precision equipment, portable
                    chamfering tools, cutting solutions, and customized
                    jig and fixture products designed to support
                    efficient manufacturing operations.
                </p>

                <div class="ekdanta-footer-social">

                    <a href="YOUR-INSTAGRAM-URL">
                        <i class="fa fa-instagram"></i>
                    </a>

                    <a href="YOUR-LINKEDIN-URL">
                        <i class="fa fa-linkedin"></i>
                    </a>

                    <a href="YOUR-YOUTUBE-URL">
                        <i class="fa fa-youtube-play"></i>
                    </a>

                    <a href="YOUR-FACEBOOK-URL">
                        <i class="fa fa-facebook"></i>
                    </a>

                </div>
            </div>

            <!-- COLUMN 2: COMPANY LINKS -->
            <div class="ekdanta-footer-company">

                <h3 class="ekdanta-footer-title">Company</h3>

                <ul class="ekdanta-footer-links">

                    <li><a href="index.php">Home</a></li>
                    <li><a href="about-us.php">About Us</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="blogs.html">Blogs</a></li>
                    <li><a href="contact-us.php">Contact Us</a></li>

                </ul>
            </div>

            <!-- COLUMN 3: PRODUCTS -->
            <div class="ekdanta-footer-products">

                <h3 class="ekdanta-footer-title">Our Products</h3>

                <div class="ekdanta-footer-product-grid">

                    <ul class="ekdanta-footer-links">

                        <li><a href="portable-chamfering-tool.php">Portable Chamfering Machine</a></li>
                        <li><a href="temperature-control-unit.php">Temperature Control Machine</a></li>
                        <li><a href="miter-saw.php">Miter Saw / Cutting Machine</a></li>
                        <li><a href="jig-fixture.php">Jig & Fixture Products</a></li>

                    </ul>

                    <!-- <ul class="ekdanta-footer-links">

                        <li><a href="#products">Industrial Fixtures</a></li>
                        <li><a href="#products">Special Purpose Tools</a></li>
                        <li><a href="#products">Metal Cutting Solutions</a></li>
                        <li><a href="#products">Beveling Machines</a></li>
                        <li><a href="#products">Precision Equipment</a></li>
                        <li><a href="#products">Customized Engineering Solutions</a></li>
                        <li><a href="#products">Industrial Tool Accessories</a></li>

                        <li>
                            <a href="#products" class="ekdanta-footer-view">
                                View All Products →
                            </a>
                        </li>

                    </ul> -->

                </div>
            </div>

            <!-- COLUMN 4: CONTACT -->
            <div class="ekdanta-footer-contact">

                <h3 class="ekdanta-footer-title">Contact Info</h3>

                <ul class="ekdanta-footer-contact-list">

                    <li>
                        <i class="fa fa-map-marker"></i>
                        <span>
                            <small>Address</small><br>
                            Plot No.05 and 06 KHNO.147 ME ,Gaziabad, Uttar Pradesh 201301
                        </span>
                    </li>

                    <li>
                        <i class="fa fa-phone"></i>
                        <span>
                            <a href="tel:YOUR-PHONE-NUMBER">+91 88767 19802</a>
                        </span>
                    </li>

                    <li>
                        <i class="fa fa-envelope"></i>
                        <span>
                            <a href="mailto:YOUR-EMAIL">Neektoss9802@gmail.com</a>
                        </span>
                    </li>

                </ul>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="ekdanta-footer-bottom">

            <span>
                Copyright &copy; 2026 Neek Toss.
                All Rights Reserved.
            </span>

            <span class="ekdanta-footer-credit">
                Designed &amp; Developed By
                Get Web India Solutions.
            </span>

        </div>

    </div>
</footer>


<!-- FOOTER -->
<!-- COLUMN 1: COMPANY -->



<!-- COLUMN 2: COMPANY LINKS -->



<!-- COLUMN 3: PRODUCTS -->



<!-- COLUMN 4: CONTACT -->

