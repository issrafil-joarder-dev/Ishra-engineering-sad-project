<?php include 'header.php'; ?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/about-2.webp');">
    <div class="page-overlay"></div>
    <div class="hero-shape hero-shape-1"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Our Team</p>
        <h1>Meet The ISHRA Team</h1>
        <p>Leadership and key team members presented with stronger personality and design.</p>
    </div>
</section>

<section class="section team-section section-soft">
    <div class="container">
        <div class="grid grid-3 team-grid">
            <?php
            $team_members = [
                ["image" => "assets/team/nipa.png", "focus" => "center 14%", "name" => "Nazma Sultana Nipa", "position" => "CEO", "description" => "Leads the organization with strategic direction, operational focus and client commitment."],
                ["image" => "assets/team/sohag.jpg", "focus" => "center 16%", "name" => "Md. Tajidur Rahman Sohag", "position" => "Engineering Director", "description" => "Responsible for engineering supervision, technical execution and project management support."],
                ["image" => "assets/team/sohel.jpeg", "focus" => "center 15%", "name" => "Tauhidur Rahman Sohel", "position" => "Head of the Accounts", "description" => "Handles financial coordination, billing, records and account-related activities."],
                ["image" => "assets/team/pinky1.jpg", "focus" => "center 8%", "name" => "Nadia Afrin", "position" => "Head of the HR", "description" => "Supports people management, coordination and internal organizational activities."],
                ["image" => "assets/team/himrl.jpeg", "focus" => "center 14%", "name" => "Sariful Momen Hemal", "position" => "Project Manager", "description" => "Coordinates project workflow, timelines and successful handover across assignments."],
                ["image" => "assets/team/anowar-1.jpg", "focus" => "center 16%", "name" => "Anowar Hoshen", "position" => "Executive Officer", "description" => "Provides organizational support in communication, administration and execution follow-up."]
            ];

            foreach($team_members as $member){
                echo "<div class='card team-card team-card-deluxe tilt-card' data-reveal>
                        <div class='image-zoom-wrap'><img src='".$member['image']."' alt='".$member['name']."'></div>
                        <div class='card-body'>
                            <div class='member-pill'>Team Member</div>
                            <h3>".$member['name']."</h3>
                            <h4>".$member['position']."</h4>
                            <p>".$member['description']."</p>
                        </div>
                      </div>";
            }
            ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
