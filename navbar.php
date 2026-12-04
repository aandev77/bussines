<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
        <a href="index.html" class="navbar-brand p-0">
            <h1 class="m-0"></i>Nusantara.Cell</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>">Beranda</a>
                <a href="about.php" class="nav-item nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>">Tentang</a>
                <a href="service.php" class="nav-item nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'service.php') echo 'active'; ?>"></a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'detail.php') echo 'active'; ?> dropdown-toggle" data-bs-toggle="dropdown">Blog</a>
                    <div class="dropdown-menu m-0">
                        <a href="blog.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'blog.php') echo 'active'; ?>">Blog Grid</a>
                        <a href="detail.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'detail.php') echo 'active'; ?>">Blog Detail</a>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link <?php if(in_array(basename($_SERVER['PHP_SELF']), ['price.php', 'feature.php', 'team.php', 'testimonial.php', 'quote.php'])) echo 'active'; ?> dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="price.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'price.php') echo 'active'; ?>">Pricing Plan</a>
                        <a href="feature.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'feature.php') echo 'active'; ?>">Our features</a>
                        <a href="team.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'team.php') echo 'active'; ?>">Team Members</a>
                        <a href="testimonial.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'testimonial.php') echo 'active'; ?>">Testimonial</a>
                        <a href="quote.php" class="dropdown-item <?php if(basename($_SERVER['PHP_SELF']) == 'quote.php') echo 'active'; ?>">Free Quote</a>
                    </div>
                </div>
                <a href="contact.php" class="nav-item nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'active'; ?>">Contact</a>
            </div>
            <button type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></button>
            <!-- <a href="https://htmlcodex.com/startup-company-website-template" class="btn btn-primary py-2 px-4 ms-3">Download Pro Version</a> -->
        </div>
    </nav>
