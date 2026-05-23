<?php include 'config.php'; ?>
<?php include 'header.php'; ?>

<?php
$clients = [
    ['name'=>'Maasranga Television','image'=>'assets/clients/maasranga.jpeg','url'=>'https://maasranga.tv/'],
    ['name'=>'HANSA','image'=>'assets/clients/hansa.jpeg','url'=>'https://hansa.com.bd/'],
    ['name'=>'Square Pharmaceuticals','image'=>'assets/clients/square.jpeg','url'=>'https://www.squarepharma.com.bd/'],
    ['name'=>'Sajan Group','image'=>'assets/clients/sajan.jpeg','url'=>'https://sajanbd.com/'],
    ['name'=>'United Hospital','image'=>'assets/clients/unitedhospital.jpeg','url'=>'https://www.united.com.bd/our-concerns/united-hospital-ltd/'],
    ['name'=>'Borak Real Estate','image'=>'assets/clients/borak.jpeg','url'=>'https://www.borakbd.com/'],
    ['name'=>'Unique Hotel & Resorts','image'=>'assets/clients/unique.jpeg','url'=>'https://www.uhrlbd.com/'],
    ['name'=>'United Group','image'=>'assets/clients/united.jpeg','url'=>'https://www.united.com.bd/']
];
?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/hero-1.webp');">
    <div class="page-overlay"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Projects</p>
        <h1>Projects & Client Portfolio</h1>
        <p>Showcasing current work and trusted organizations connected with ISHRA Engineering.</p>
    </div>
</section>

<section class="section section-layered">
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <p class="section-tag">Our Projects</p>
                <h2>Project Highlights</h2>
            </div>
        </div>

        <div class="grid grid-3">
            <?php
            $q = mysqli_query($conn,"SELECT * FROM projects ORDER BY id DESC");
            while($r = mysqli_fetch_assoc($q)){
                echo "<div class='card project-card tilt-card' data-reveal>
                        <div class='image-zoom-wrap'><img src='assets/projects/".$r['image']."' alt='".htmlspecialchars($r['title'])."'></div>
                        <div class='card-body'>
                            <div class='card-badge'>Project</div>
                            <h3>".htmlspecialchars($r['title'])."</h3>
                            <p>".htmlspecialchars($r['description'])."</p>
                        </div>
                      </div>";
            }
            ?>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-head center-head" data-reveal>
            <div>
                <p class="section-tag center">Previous Clients</p>
                <h2 class="center">Official Client Logos</h2>
                <p class="section-intro center">Click a logo to visit the client’s official website.</p>
            </div>
        </div>

        <div class="client-portfolio-grid">
            <?php foreach($clients as $client){ ?>
                <a href="<?php echo $client['url']; ?>" target="_blank" class="portfolio-client-card" data-reveal title="Visit <?php echo htmlspecialchars($client['name']); ?>">
                    <img src="<?php echo $client['image']; ?>" alt="<?php echo htmlspecialchars($client['name']); ?> logo">
                    <span><?php echo htmlspecialchars($client['name']); ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
