<header id="head">
		<!-- Menu content-->
		<div id="main_header_content">

			<!-- Groups lefthand elements of the menu, title, logo, and page links -->
			<div id="lefthand">

				<!-- Groups the logo and acronym version of the company name -->
				<div id="logo_title">
					<!-- Logo, clicking on the logo takes you to the homepage -->
					<a href="index.php" title="Homepage"><img id="logo" alt="ATCM logo" title="ATCM: to Homepage"
							src="images/temp_logo.png" loading="lazy"></a>
					<!-- Short company name -->
					<h1 id="short_name">ATCM</h1>
				</div>

				<!-- Long company name -->
				<h1 id="name">Austech Computing and Manufacturing</h1>
                <?php echo "<!-- <p>$current_page</p> -->" ?>
				<!-- Menu links -->
				<nav id="page_menu">
					<label id="hamburger">Pages&#9662;</label>
					<ul id="menu_list">
						<li><a title="Home Page" href="index.php" <?php if ($current_page == "index"){echo "id = \"active\""; }?>>Home</a></li>
						<li><a title="Job Desription Page" href="jobs.php" <?php if ($current_page == "jobs"){echo "id = \"active\""; }?>>Jobs</a></li>
						<li><a title="Appliation Page" href="apply.php" <?php if ($current_page == "apply"){echo "id = \"active\""; }?>>Apply</a></li>
						<li><a title="About Page" href="about.php" <?php if ($current_page == "about"){echo "id = \"active\""; }?>>About</a></li>
					</ul>
				</nav>
			</div>

			<!-- Groups righthand elements of the menu, email button -->
			<div id="righthand">
				<!-- Email link -->
				<a class="email" id="small_email" title="Email for further infomation"
					href="mailto:info@austechcm.com.au">&#128386;</a>
				<a class="email" id="large_email" title="Email for further infomation"
					href="mailto:info@austechcm.com.au">info@ATCM.com.au</a>
			</div>
		</div>
		<hr>
	</header>