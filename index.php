<?php
include 'db.php';

// Boards for the Service menus; same source as the cards further down.
$navBoards = [];
$navResult = $conn->query("SELECT id, name FROM boards WHERE level = 'faculty' ORDER BY id");
if ($navResult) {
    $navBoards = $navResult->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HaMro ScHooL</title>
  <link rel="stylesheet" href="style.css">
  <script type="text/javascript" src="app.js" defer></script>
</head>
<body>
  <!-- -----------------------Open-menu Section---------------------------- -->
  <nav id="sidebar">
    <ul>
      <li>
        <span class="logo">HaMroScHooL</span>
        <button onclick=toggleSidebar() id="toggle-btn">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/></svg>
        </button>
      </li>

      <li>
        <a href="profile_login/mo.html">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-240v-32q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v32q0 33-23.5 56.5T720-160H240q-33 0-56.5-23.5T160-240Zm80 0h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
          <span>Profile</span>
        </a>
      </li>

      <li class="active">
        <a href="index.html">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z"/></svg>
          <span>Home</span>
        </a>
      </li>
      <li>
        <a href="../our_project/About/about.html">
          <svg  xmlns="http://www.w3.org/2000/svg"height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z"/></svg>
          <span>About</span>
        </a>
      </li>
      <li>
        <button onclick=toggleSubMenu(this) class="dropdown-btn">
         <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#e8eaed">
         <path d="M16.7 4.3c1.1 1.1 1.1 2.9 0 4L14.4 12.3c-.3.3-.7.5-1.1.5s-.8-.2-1.1-.5l-1.5-1.5c-.3-.3-.5-.7-.5-1.1s.2-.8.5-1.1l3.4-3.4c.8-.8 2-.8 2.8 0zm-2.6 5.2l-1.1 1.1 2.4 2.4c.3.3.3.8 0 1.1-.3.3-.8.3-1.1 0L12 12l-2.5-2.5c-.3-.3-.3-.8 0-1.1s.8-.3 1.1 0l2.5 2.5L14.1 9.5zM11 14c-1.1 0-2 .9-2 2v1h-3v2h3v3h2v-3h3v-2h-3v-1c0-1.1-.9-2-2-2z" />
        </svg>
          <span>Service</span>
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/></svg>
        </button>
        <ul class="sub-menu">
          <div>
            <?php foreach ($navBoards as $navBoard): ?>
            <li><a href="browse.php?board=<?= (int) $navBoard['id'] ?>"><?= htmlspecialchars($navBoard['name']) ?></a></li>
            <?php endforeach; ?>
          </div>
        </ul>
      </li>
      <li>

          <button onclick=toggleSubMenu(this) class="dropdown-btn">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#e8eaed">
        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-12c-1.1 0-2 .9-2 2v4c0 1.1.9 2 2 2s2-.9 2-2V8c0-1.1-.9-2-2-2zm0 6h-2V8h2v6z"/>
        </svg>
          <span>Notice</span>
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/></svg>
        </button>
        <ul class="sub-menu">
          <div>
            <li><a href="https://www.see.gov.np/info_center/notices">SECONDARY</a></li>
            <li><a href="https://neb.gov.np/">NEB</a></li>
            <li><a href="https://itms.ctevt.org.np:5580/notices">CTEVT</a></li>
             <li><a href="https://tu.edu.np/notices">UNIVERSITY</a></li>
          </div>
        </ul>
      </li>
      <li>

          <button onclick=toggleSubMenu(this) class="dropdown-btn">
           <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#e8eaed">
            <path d="M9 2H5c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8l-6-6H9zm3 7h5v2h-5v-2zm0 4h5v2h-5v-2zm-6-4h5v2H6v-2zm0 4h5v2H6v-2zm7-10.5L18.5 8H13V3.5z" />
         </svg>
          <span>Result</span>
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/></svg>
        </button>
        <ul class="sub-menu">
          <div>
            <a href="https://see.ntc.net.np/">SEE</a>
            <a href="https://neb.ntc.net.np/">NEB</a>
            <a href="https://itms.ctevt.org.np:5580/check_results">CTEVT</a>
            <a href="https://tuexam.edu.np/otuexam/tuexam/">University</a>
          </div>
        </ul>
      </li>

      <li>
        <a href="calendar.html">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#e8eaed">
         <path d="M3 3h18c1.1 0 1.99.9 1.99 2L22 18c0 1.1-.89 2-1.99 2H4c-1.1 0-2-.9-2-2V5c0-1.1.9-2 2-2zm0 2v12h16V5H4zm1 3h14v2H5V8zm0 3h14v2H5v-2zm0 3h14v2H5v-2z"/>
         </svg>
          <span>Chart-Box</span>
        </a>
      </li>
      <li>
        <a href="../Hamroschool/Team/team.html">
          <svg  xmlns="http://www.w3.org/2000/svg"height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed"><path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z"/></svg>
          <span>Team</span>
        </a>
      </li>
    </ul>
  </nav>
  <!-- ----------------------- Open-menu End ---------------------------- -->
  <main>
 <!-- ----------------------- Top Navigation ---------------------------- -->
    <div class="cooontainer">
      <header>
        <nav class="navbar">
            <!-- Logo Section -->
            <div class="logo">
                <img src="Photo/Hamroschool.logo.png" alt="EduLogo" class="edu-logo">
                HaMro ScHooL
            </div>
            
            <!-- Navigation Links -->
            <ul class="nav-links" id="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li class="dropdown">
                    <a href="#" class="dropbtn">Service</a>
                    <div class="dropdown-content">
                        <?php foreach ($navBoards as $navBoard): ?>
                        <a href="browse.php?board=<?= (int) $navBoard['id'] ?>"><?= htmlspecialchars($navBoard['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </li>
                <li class="dropdown">
                  <a href="#" class="dropbtn">Notice</a>
                   <div class="dropdown-content">
                       <a href="https://see.ntc.net.np/">SEE</a>
                       <a href="https://neb.ntc.net.np/">NEB</a>
                      <a href="https://itms.ctevt.org.np:5580/check_results">CTEVT</a>
                       <a href="https://tuexam.edu.np/otuexam/tuexam/">University</a>
                   </div>
                  </li>
                <li class="dropdown">
                  <a href="#" class="dropbtn">Result</a>
                   <div class="dropdown-content">
                       <a href="https://see.ntc.net.np/">SEE</a>
                       <a href="https://neb.ntc.net.np/">NEB</a>
                      <a href="https://itms.ctevt.org.np:5580/check_results">CTEVT</a>
                       <a href="https://tuexam.edu.np/otuexam/tuexam/">University</a>
                   </div>
                  </li>
                <li><a href="#">Chart</a></li>
            </ul>

            <!-- Search Box -->
            <div class="search-box">
                <input type="text" placeholder="Search..." id="search-input">
                <button id="search-btn">&#128269;</button>
            </div>

            <!-- Hamburger Icon for Mobile -->
            <div class="menu-icon" onclick="toggleMenu()">☰</div>
        </nav>
    </header>
    <script src="script.js"></script>
    </div>
<!-- ----------------------- Top Navigation End ---------------------------- -->
<!-- ----------------------- Home page section ---------------------------- -->
    <div class="conotent">
      <h1>Wel come To</h1>
     <h2><br><span>HaMro ScHool</span> <br></h2>
     <h3>Course</h3>
     
            <p class="par">हाम्रो स्कुल वेबसाइट हाम्रो स्कुलको आधिकारिक अनलाइन प्लेटफर्म हो,<br>
                       जहाँ अभिभावक, विद्यार्थी, र शिक्षकहरूका लागि स्कुलसँग सम्बन्धित सबै <br>जानकारी उपलब्ध हुन्छ।यस वेबसाइटमा पाठ्यक्रम, प्रवेश प्रक्रिया, शिक्षक <br>हरूको विवरण, परीक्षा तालिका, र अतिरिक्त क्रियाकलापहरूको जानकारी <br>सजिलै प्राप्त गर्न सकिन्छ।</p>
                       <button class="cn"><a href="#">JOIN US</a></button>

                       <div class="foorm">
                       <div class="coontainer">
                      <div class="central-circle">
                      <div class="circle-design">
                       <img src="Photo/Hamroschool.logo.png" width="100" height="150">
                        </div> 
                     </div>
                   </div>

                  
<div class="card-wrapper">
<?php
$positions = ['card-top-left', 'card-top-right', 'card-bottom-left', 'card-bottom-right'];
$i = 0;

$sql = "SELECT id, name, description, image, link, background_color FROM boards WHERE level = 'faculty'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $desc = htmlspecialchars($row['description']);
        $img = htmlspecialchars($row['image']);
        // Each board opens the dynamic browse page; no per-board page is needed.
        $link = 'browse.php?board=' . (int) $row['id'];
        $bg = htmlspecialchars($row['background_color']);

        $posClass = $positions[$i % count($positions)];
        $i++;

        echo '
    <a href="' . $link . '" style="text-decoration: none; color: inherit;">
    <div class="course-card ' . $posClass . '" style="background-color:' . $bg . ';">
        <div class="corner-label">' . $name . '</div>
        <div class="corner-labelll">
            <img src="' . $img . '" alt="' . $name . '" width="20" height="20">
        </div>
        <h3>' . $desc . '</h3>
        <p class="card-title">' . $name . '</p>
    </div>
</a>';

    }
} else {
    echo "<p>No faculty data found.</p>";
}

$conn->close();
?>
</div>


                   <!-- 
    <div class="card-wrapper">
            <div class="course-card card-top-left">
                <div class="corner-labell">UNIVERSITY</div>
              <div class="corner-labelll">
                <img src="Photo/University_logo.svg.png" alt="Civil Engineering" width="20" height="20"> 
                </div>
                <h3>विश्वविद्यालय स्तरको शिक्षा नेपालको शैक्षिक प्रणालीमा महत्वपूर्ण भूमिका खेल्छ</h3>
                <a href="UNIVERSITY/faculty.html">UNIVERSITY</a>
            </div>
            <div class="course-card card-top-right">
               <div class="corner-label">CTEVT</div>
                <div class="corner-labelll">
                <img src="Photo/ctevt.png" alt="Civil Engineering" width="20" height="20"> 
                </div>
                <h3>Council for Technical Education and Vocational Training</h3>
                <a href="CTEVT/faculty.html">CTEVT</a>
            </div>
            <div class="course-card card-bottom-left">
               <div class="corner-label">NEB</div>
               <div class="corner-labelll">
                <img src="Photo/NEB.jpeg" alt="Civil Engineering" width="20" height="20"> 
                </div>
                <h3>NEB (राष्ट्रिय परीक्षा बोर्ड) नेपालमा माध्यमिक र उच्च माध्यमिक शिक्षा सम्बन्धी परीक्षा </h3>
                <a href="NEB/faculty.html">NEB</a>
                
            </div>
            <div class="course-card card-bottom-right">
                <div class="corner-label">SECONDARY</div>
                <div class="corner-labelll">
                <img src="Photo/secondary.png" alt="Civil Engineering" width="20" height="20"> 
                </div>
                <h3>माध्यमिक स्तरको शिक्षा नेपालको शैक्षिक प्रणालीमा एक महत्वपूर्ण चरण हो</h3>
                <a href="SECONDARY/faculty.html">SECONDARY</a>

            </div>
        </div>
    </div> -->
<!-- ----------------------- Top Home page End ---------------------------- -->
<!-- ----------------------- Footer Section ---------------------------- -->

     <footer class="footer-distributed">

        <div class="footer-left">
            <h4> <span>HaMro ScHooL</span></h4>
            <p class="footer-links">
                <a href="HOME/HOME/home.html">Home</a>
                |
                <a href="ABOUT/ABOUT.html">About</a>
                |
                <a href="HOME/HOME/home.html">service</a>
                |
                <a href="Team/team.html">Design<a/>
                |
                 <a href="CONTACT/CONTACT.html">Notice</a>
                |
                <a href="CONTACT/CONTACT.html">Result</a>
                |
                <a href="CONTACT/CONTACT.html">Chart-Box</a>
                |
                
            </p>

            <p class="footer-company-name">Copyright © 2024<strong>uniquDeveloper </span> all right recived </p>
        </div>

        <div class="footer-center">
            <div>
                <i class="fa fa-map-marker"></i>
                <p>kathamandu Nepal </p>
            </div>

            <div>
                <i class="fa fa-phone"></i>
                <p>+9779800000000</p>
            </div>
            <div>
                <i class="fa fa-envelope"></i>
                <p><a href="hamroschool.np@gmail.com">hamroschool.np@gmail.com</a>
            </div>
        </div>
        <div class="footer-right">
            <p class="footer-company-about">
                <span>HamRo ScHool</span>
                <strong>HaMro ScHool</strong> "Our school’s website is  a solution provider. We do can offer answers to exam questions or materials intended to give direct solutions. Our goal is to provide students with educational resources, information, and inspiration to help them enhance their learning experience. We aim to simplify the learning process and contribute to the overall development of students."
            </p>
              <div class="icons">
                        <a href="#"><ion-icon name="logo-facebook"></ion-icon></a>
                        <a href="#"><ion-icon name="logo-instagram"></ion-icon></a>
                        <a href="#"><ion-icon name="logo-twitter"></ion-icon></a>
                        <a href="#"><ion-icon name="logo-google"></ion-icon></a>
                        <a href="#"><ion-icon name="logo-skype"></ion-icon></a>
             </div>
        </div>
    </footer>
 <!-- ----------------------- Footer section Send---------------------------- -->
  </main>
</body>
</html>