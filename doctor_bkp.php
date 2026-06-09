<?php include 'header.php'; ?>
<?php include 'config/database.php'; ?>

    <!-- Page Header Start -->
	<div class="page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-3" data-cursor="-opaque">Our Doctors</h1>
						<nav class="wow fadeInUp">
                            <ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">home</a></li>
								<li class="breadcrumb-item active" aria-current="page">our doctors</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Our Doctors Section Start -->
    <div class="our-doctors">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our Doctors</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Meet Our Experienced Team</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Well experienced and most caring team of doctors to ensure the best treatments for all your dental problems.
                        </p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <?php
            // Fetch team members from database
            try {
                $team_sql = "SELECT * FROM team WHERE status = 'active' ORDER BY team_id ASC";
                $team_members = fetchAll($team_sql);
            } catch (Exception $e) {
                $team_members = [];
            }
            ?>

            <!-- Main Doctors -->
            <div class="row justify-content-center top-doctors">
                <?php if (!empty($team_members)): ?>
                    <?php 
                    $main_doctors = array_slice($team_members, 0, 2);
                    foreach ($main_doctors as $index => $doctor): 
                    ?>
                    <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay="<?= $index * 0.25 ?>s">
                        <div class="doctor-item large">
                            <div class="doctor-img">
                                <?php if (!empty($doctor['image'])): ?>
                                    <img src="<?= htmlspecialchars($doctor['image']) ?>" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php else: ?>
                                    <img src="images/dental/5.jpg" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="doctor-content">
                                <h3><?= htmlspecialchars($doctor['team_name']) ?></h3>
                                <p><?= htmlspecialchars($doctor['specialization']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default doctors if no database team members -->
                    <div class="col-lg-5 col-md-6 wow fadeInUp">
                        <div class="doctor-item large">
                            <div class="doctor-img">
                                <img src="images/dental/5.jpg" alt="Dr. Sreedhar Reddy">
                            </div>
                            <div class="doctor-content">
                                <h3>Dr. Sreedhar Reddy</h3>
                                <p>Chief Dental Surgeon</p>
                            </div>
                        </div>
                    </div>
            
                    <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay="0.25s">
                        <div class="doctor-item large">
                            <div class="doctor-img">
                                <img src="images/dr harini.png" alt="Dr. Harini Reddy">
                            </div>
                            <div class="doctor-content">
                                <h3>Dr. Harini Reddy</h3>
                                <p>Orthodontist & Cosmetic Dental Surgeon</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mini Doctors Scroll -->
            <div class="team-scroll-wrapper">
                <div class="team-scroll">
                    <?php if (!empty($team_members)): ?>
                        <!-- Doctor Cards Start -->
                        <?php foreach ($team_members as $doctor): ?>
                        <div class="team-member-item">
                            <div class="team-image">
                                <?php if (!empty($doctor['image'])): ?>
                                    <img src="<?= htmlspecialchars($doctor['image']) ?>" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php else: ?>
                                    <img src="images/doct7.jpeg" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="team-content">
                                <h3><?= htmlspecialchars($doctor['team_name']) ?></h3>
                                <p><?= htmlspecialchars($doctor['specialization']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <!-- Duplicate for seamless infinite loop -->
                        <?php foreach ($team_members as $doctor): ?>
                        <div class="team-member-item">
                            <div class="team-image">
                                <?php if (!empty($doctor['image'])): ?>
                                    <img src="<?= htmlspecialchars($doctor['image']) ?>" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php else: ?>
                                    <img src="images/doct7.jpeg" alt="<?= htmlspecialchars($doctor['team_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="team-content">
                                <h3><?= htmlspecialchars($doctor['team_name']) ?></h3>
                                <p><?= htmlspecialchars($doctor['specialization']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default team members if no database team members -->
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct7.jpeg" alt="Dr. T. Sumanth Krishna">
                            </div>
                            <div class="team-content">
                                <h3>Dr. T. Sumanth Krishna</h3>
                                <p>Consultant Implantologist</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct4.jpeg" alt="Dr. Manoj Kumar Morla">
                            </div>
                            <div class="team-content">
                                <h3>Dr. Manoj Kumar Morla</h3>
                                <p>Dental Surgeon</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct6.jpeg" alt="Dr. M. Nagarjuna">
                            </div>
                            <div class="team-content">
                                <h3>Dr. M. Nagarjuna</h3>
                                <p>Consultant Endodontist</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct3.jpeg" alt="Dr. Vijay Chintha, MDS">
                            </div>
                            <div class="team-content">
                                <h3>Dr. Vijay Chintha, MDS</h3>
                                <p>Endodontist & Aesthetic Dentist</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct1.jpeg" alt="Dr. William">
                            </div>
                            <div class="team-content">
                                <h3>Dr. William</h3>
                                <p>General Dentist</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct2.jpeg" alt="Dr. M. V. Deeksha">
                            </div>
                            <div class="team-content">
                                <h3>Dr. M. V. Deeksha</h3>
                                <p>Preventive & Restorative Dentistry</p>
                            </div>
                        </div>
                        <div class="team-member-item">
                            <div class="team-image">
                                <img src="images/doct5.jpeg" alt="Dr. Vyshnavi">
                            </div>
                            <div class="team-content">
                                <h3>Dr. Vyshnavi</h3>
                                <p>General Dentist</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Doctors Section End -->

<?php include 'footer.php'; ?>
