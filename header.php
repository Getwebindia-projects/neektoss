<header class="site-header header-style-1 header-fixed nav-wide mobile-sider-drawer-menu">

    <!-- TOP BAR -->
    <div class="ekdanta-topbar">
        <div class="container">
            <div>
                <a href="mailto:Neektoss9802@gmail.com">
                    <i class="fa fa-envelope"></i> Neektoss9802@gmail.com
                </a>

                <a href="tel:+918876719802">
                    <i class="fa fa-phone"></i> +91 88767 19802
                </a>
            </div>

            <span class="ekdanta-cert">
                <i class="fa fa-check-circle"></i> Quality Products &amp; Reliable Solutions
            </span>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <div class="main-bar-wraper" style="height: 100px; color: #fff;">
        <div class="main-bar p-t5">
            <div class="container">

                <!-- LOGO - ORIGINAL PATH UNCHANGED -->
                <div class="logo-header">
                    <div class="logo-header-inner logo-header-one">
                        <a href="index.php">
                            <img src="images/ekdanta-logo.png" alt="Neek Toss Logo" />
                        </a>
                    </div>
                </div>

                <!-- MOBILE MENU BUTTON -->
                <button id="mobile-side-drawer" type="button"
                    aria-label="Open menu" aria-expanded="false">
                    <span class="icon-bar bar-one"></span>
                    <span class="icon-bar bar-two"></span>
                    <span class="icon-bar bar-three"></span>
                </button>

                <!-- EXTRA NAV -->
                <div class="extra-nav">
                    <div class="extra-cell">

                        <a href="tel:+918876719802"
                            class="ekdanta-header-contact"
                            aria-label="Call +91 88767 19802">
                            <i class="fa fa-phone fa-1x"></i>
                        </a>

                        <a href="mailto:Neektoss9802@gmail.com"
                            class="ekdanta-header-contact"
                            aria-label="Email Neek Toss">
                            <i class="fa fa-envelope fa-1x"></i>
                        </a>

                        <a href="contact-us.php"
                            class="site-button btn-effect ekdanta-enquiry-btn">
                            Enquire Now
                        </a>

                    </div>
                </div>

                <!-- MAIN NAVIGATION -->
                <div class="header-nav">
                    <ul class="nav navbar-nav">

                        <li><a href="index.php">Home</a></li>

                        <li><a href="about-us.php">About Us</a></li>

                        <!-- PRODUCTS DROPDOWN -->
                        <li>
                            <a href="#">Our Products</a>
                            <ul class="sub-menu pp-products-dropdown">

                                <li>
                                    <a href="temperature-control-unit.php">
                                        Temperature Control Unit
                                    </a>
                                </li>

                                <li>
                                    <a href="miter-saw.php">
                                        Miter Saw / Cutting Machine
                                    </a>
                                </li>

                                <li>
                                    <a href="jig-fixture.php">
                                        Jig &amp; Fixture
                                    </a>
                                </li>

                                <li>
                                    <a href="portable-chamfering-tool.php">
                                        Portable Chamfering Tool
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <!-- MACHINES DROPDOWN -->
                        <!-- <li>
                            <a href="#">Machines We Have</a>
                            <ul class="sub-menu pp-products-dropdown">

                                <li><a href="corrugation-machine.html">Corrugation Machine</a></li>

                                <li><a href="gluing-pasting-machine.html">Gluing / Pasting Machine</a></li>

                                <li><a href="sheet-pressing-machine.html">Sheet Pressing Machine</a></li>

                                <li><a href="die-punching-machine.html">Die Punching Machine</a></li>

                                <li><a href="stitching-machine.html">Stitching Machine</a></li>

                                <li><a href="board-cutter.html">Board Cutter</a></li>

                                <li><a href="creasing-machine.html">Creasing Machine</a></li>

                                <li><a href="semi-automatic-carton-folding-machine.html">
                                    Semi-Automatic Carton Folding Machine
                                </a></li>

                                <li><a href="hot-stamping-printing-machine.html">
                                    Hot Stamping Printing Machine
                                </a></li>

                                <li><a href="poly-tube-blowing-machine.html">
                                    Poly Tube Blowing Machine
                                </a></li>

                                <li><a href="poly-cutting-machine.html">
                                    Poly Cutting Machine
                                </a></li>

                                <li><a href="bopp-tape-slitter-machine.html">
                                    BOPP Tape Slitter Machine
                                </a></li>

                                <li><a href="air-compressor.html">Air Compressor</a></li>

                            </ul>
                        </li> -->
                        <li><a href="gallery.html">Our Blogs</a></li>

                        <li><a href="gallery.php">Our Gallery</a></li>

                        <li><a href="contact-us.php">Contact Us</a></li>

                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- MOBILE MENU SCRIPT -->
    <script>
        (function () {
            var header = document.currentScript.parentElement;
            var drawerButton = header.querySelector('#mobile-side-drawer');
            var navigation = header.querySelector('.header-nav');

            if (!drawerButton || !navigation) {
                return;
            }

            navigation.querySelectorAll('.sub-menu, .mega-menu').forEach(function (submenu) {
                var item = submenu.parentElement;
                var link = item.querySelector(':scope > a');

                item.classList.add('has-child');

                if (link && !item.querySelector(':scope > .submenu-toogle')) {
                    var submenuButton = document.createElement('button');

                    submenuButton.type = 'button';
                    submenuButton.className = 'fa fa-plus submenu-toogle';
                    submenuButton.setAttribute('aria-label', 'Toggle submenu');
                    submenuButton.setAttribute('aria-expanded', 'false');

                    link.insertAdjacentElement('afterend', submenuButton);
                }
            });

            function isMobile() {
                return window.matchMedia('(max-width: 991px)').matches;
            }

            function setMenuState(isOpen) {
                header.classList.toggle('ekdanta-mobile-nav-open', isOpen);
                header.classList.toggle('active', isOpen);
                navigation.classList.toggle('show', isOpen);
                navigation.classList.toggle('open', isOpen);
                navigation.classList.toggle('active', isOpen);

                drawerButton.setAttribute('aria-expanded', String(isOpen));
                drawerButton.setAttribute(
                    'aria-label',
                    isOpen ? 'Close menu' : 'Open menu'
                );
            }

            document.addEventListener('click', function (event) {
                if (!isMobile()) {
                    return;
                }

                var toggle = event.target.closest(
                    '#mobile-side-drawer, .header-nav .submenu-toogle'
                );

                if (!toggle) {
                    if (
                        header.classList.contains('ekdanta-mobile-nav-open') &&
                        !header.contains(event.target)
                    ) {
                        setMenuState(false);
                    }
                    return;
                }

                event.preventDefault();
                event.stopImmediatePropagation();

                if (toggle === drawerButton) {
                    setMenuState(
                        !header.classList.contains('ekdanta-mobile-nav-open')
                    );
                    return;
                }

                var item = toggle.parentElement;
                var isOpen = !item.classList.contains('nav-active');

                item.parentElement
                    .querySelectorAll(':scope > .has-child.nav-active')
                    .forEach(function (openItem) {
                        openItem.classList.remove('nav-active');

                        var openToggle = openItem.querySelector(
                            ':scope > .submenu-toogle'
                        );

                        if (openToggle) {
                            openToggle.setAttribute('aria-expanded', 'false');
                        }
                    });

                item.classList.toggle('nav-active', isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));

            }, true);

            navigation.addEventListener('click', function (event) {
                if (
                    isMobile() &&
                    event.target.closest('a[href]:not([href="#"])')
                ) {
                    setMenuState(false);
                }
            });

        }());
    </script>

</header>