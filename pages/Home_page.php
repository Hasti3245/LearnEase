<html>
<head>
    <title>E-learning Website</title>
    <link rel="stylesheet" type="text/css" href="home_page.php">    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css" rel="stylesheet">


        <style>

               .nav-link{
                    transition: 1s;
               }
               .card{
                transition: 0.5s;
               }    
               .card:hover{
                        transform: scale(1.1);
                        background-color: #ebfaf9; 
               }
               .dropdown-item:hover{
                       background-color: #3659e3;
                       color: white;
                       transition: 0.5s;
               }

               #footer{
                text-decoration: none;
                color:white;
               }
               #footer:hover{
                text-decoration: underline;
               }

               .sticky{
                position :fixed;
                bottom : 10px;
                right: 30px;
               }

               #mySidenav a {
                left: -103px; /* Adjusted to fit icon width */
                transition: 0.3s;
                padding: 15px;
                width: 150px; /* Adjusted to fit text and icons */
                text-decoration: none;
                font-size: 20px;
                color: white;
                border-radius: 0 5px 5px 0;
                position: fixed; 
                margin-top:450px;
                margin-bottom:10px;
              }

              #mySidenav a:hover {
                left: 0;
              }

              #about {
                top: 20px;
                background-color: #04AA6D;
                margin-bottom:10px;
              }

              #blog {
                top: 80px;
                background-color: #2196F3;
                margin-bottom:10px;
              }

              #projects {
                top: 140px;
                background-color: #f44336;
                margin-bottom:10px;
              }

              #contact {
                top: 200px;
                background-color: #555;
                margin-bottom:20px;
              }

              #mySidenav i {
                margin-left: 30px; /* Consistent margin for all icons */
              }

              .login{
	              width: 100%;
	              height: 600px;
	              background-color: #ebfaf9;
	              margin-top: -21px;
	              color: #48d1cc;
}

                .nav-link:hover{
	                    background-color: #4567ed;
	                    border-radius: 10px;
}

                .nav-link{
	                border-radius: 10px;
}
        </style>
    </head>
    <body>

                        <!-- NAVBAR SECTION START -->
     
        <nav class="navbar navbar-expand-lg" style="background-color: #ebfaf9;">
        <div class="container-fluid">

      <a href="home_page.php">
        <span><img src="elogo.png" width="90px" height="90px"></span>
      </a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation" style="margin-left: 600px;">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="Home_page.php" style="margin-left:20px;color:black;font-size:20px;">Home</a>
        <a class="nav-link" href="#logins" style="margin-left:20px;color:black;font-size:20px;">Logins</a>
        <a class="nav-link" href="#Courses" style="margin-left:20px;color:black;font-size:20px;">Courses</a>
        <a class="nav-link" href="index.html" style="margin-left:20px;color:black;font-size:20px;">Assessment</a>
        <a class="nav-link" href="#aboutus" style="margin-left:20px;color:black;font-size:20px;">About Us</a>
        <a class="nav-link" href="#contectus" style="margin-left:20px;color:black;font-size:20px;">Contact Us</a>
        <!--<a class="nav-link" href="gallery.html" style="margin-left:20px;color:black;font-size:20px;">Gallery</a>-->
       <!-- <a class="nav-link" href="index.html" style="margin-left:20px;color:black;font-size:20px;">Book an Appointment</a>-->
      </div>
    </div>
         <a href="userlogin.php" class="btn btn-primary btn-lg" style="width:110px;font-size:20px;text-align:center;">Log Out</a>
  </div>
        </nav>
<img src="homepageimg.jpg" class="img-fluid" alt="..."style="width: 1500px; height: 600px;">

                        <!-- NAVBAR SECTION END -->


                        <!-- LOGINS SECTION START -->

<div class="containar" style="background-color:#ebfaf9; font-size: 50px;">
  <br>
  <div class="row justify-content-lg-center" id="logins">
                        <div class="col-12 col-lg-4 col-sm-12 text-center">
                                Logins
                        </div>
                </div>
         <div class="row py-5 px-5" style="margin-left:35px;">

                <div class="col-12 col-lg-4 col-sm-7 mb-5 mx-auto d-block">
                     <img src="userlogin.jpg" class="image-fluid" width="400px" height="250px" alt="...">
                        <div class="row">
                                    <div class="col-sm-6">
                                        <div class="card" style="margin-left:10px;margin-top:-50px;width:380px;">
                                              <div class="card-body">
                                                    <h5 class="card-title text-center">User Login</h5>
                                                            <a href="userlogin.php" class="btn btn-primary" style="margin-left:140px;">login</a>
                                                </div>
                                        </div>
                                    </div>
                        </div>
                </div>

                <div class="col-12 col-lg-4 col-sm-7 mb-5 mx-auto d-block">
                     <img src="adminlogin.jpg" class="image-fluid" width="400px"  height="250px" alt="...">
                        <div class="row">
                                    <div class="col-sm-6">
                                        <div class="card" style="margin-left:10px;margin-top:-50px;width:380px;">
                                              <div class="card-body">
                                                    <h5 class="card-title text-center">Admin Login</h5>
                                                            <a href="adminlogin.php" class="btn btn-primary" style="margin-left:140px;">login</a>
                                                </div>
                                        </div>
                                    </div>
                        </div>
                </div>

                
         </div>
</div>

                        <!-- LOGINS SECTION END -->


                        <!-- OUR Courses SECTION START -->


<div class="containar">
                <br><br>
                <div class="row justify-content-lg-center" id="Courses">
                        <div class="col-12 col-lg-4 col-sm-12 text-center" style="font-size:40px;">
                               <b><font color="6300BEFF" sixe="10">Our Courses</font></b>
                               <div class="col-12 col-lg-12 col-sm-12 text-center" style="font-size:15px;">
                                Take a look at some of Computer Language Courses.
                                </div>
                        </div>
                        <div class="row px-5 justify-content-lg-center" style="margin-top:70px;">
                                        <div class="col-sm-4 mb-5">
                                                <div class="card">
                                                   <a style="text-decoration:none;color:black;"> <div class="card-body">
                                                        <img src="javaimg.jpg" class="image-fluid mx-auto d-block" width="200px"  height="100px" alt="..." style="margin-left:175px;">
                                                         <a href="javaContent.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:130px;font-size:20px;text-align:center;">JAVA</a>
                                                   </a>
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="col-sm-4 mb-5">
                                                <div class="card" style="">
                                                   <a style="text-decoration:none;color:black;"><div class="card-body">
                                                        <img src="python1.webp" class="image-fluid mx-auto d-block" width="150px"  height="100px" alt="..." style="margin-left:175px;">
                                                        <a href="python.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:150px;font-size:20px;text-align:center;margin-left:140px;">PYTHON</a>
                                                   </a>       
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="col-sm-4 mb-5">
                                                <div class="card" style="">
                                                   <a style="text-decoration:none;color:black;"><div class="card-body">
                                                        <img src="cimage.png" class="image-fluid mx-auto d-block" width="100px"  height="100px" alt="..." style="margin-left:175px;">
                                                        <a href="ClangContent.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:150px;font-size:20px;text-align:center;margin-left:139px;">C</a>
                                                   </a>        
                                                        </div>
                                                </div>
                                        </div>
                         </div>
                        
                         <div class="row px-5 justify-content-lg-center" style="margin-top:30px;">
                                        <div class="col-sm-4 mb-5">
                                                <div class="card" >
                                                   <a style="text-decoration:none;color:black;"><div class="card-body">
                                                        <img src="phpimg.png" class="image-fluid mx-auto d-block" width="100px"  height="100px" alt="..." style="margin-left:175px;">
                                                        <a href="phpContent.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:180px;font-size:20px;text-align:center;margin-left:125px;">PHP</a>
                                                   </a>        
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="col-sm-4 mb-5">
                                                <div class="card">
                                                   <a style="text-decoration:none;color:black;"><div class="card-body">
                                                        <img src="jsimg.webp" class="image-fluid mx-auto d-block" width="120px"  height="100px" alt="..." style="margin-left:175px;">
                                                        <a href="jsContent.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:160px;font-size:20px;text-align:center;margin-left:135px;">JAVA SCRIPT</a>
                                                   </a>      
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="col-sm-4 mb-5">
                                                <div class="card">
                                                   <a style="text-decoration:none;color:black;"><div class="card-body">
                                                        <img src="c++img.png" class="image-fluid mx-auto d-block" width="100px"  height="100px" alt="..." style="margin-left:175px;">
                                                        <a href="c++Content.html" class="btn btn-primary btn-lg mt-3 mx-auto d-block" style="width:190px;font-size:20px;text-align:center;margin-left:115px;">C++</a>
                                                   </a>       
                                                        </div>
                                                </div>
                                        </div>
                         </div>
                        
                </div>
        </div>


    </section>

                        <!-- OUR COURSES SECTION END -->


                        <!-- ABOUT SECTION START -->


    <div class="container">
                <div class="row" id="aboutus">
                        <div class="col col-lg-6 col-sm-12 py-5">
                                <img src="aboutusimg.jpg" class="image-fluid mx-auto d-block" style="width:550px;height:425px;margin-right:50px;overflow:auto;margin-top: 70px;" alt="...">
                        </div>
                        <div class="col col-lg-6 col-sm-12 py-5">
                        <h3><b><font size="7">About Our Website</b></h3> </font>
                        <p style="text-align: justify;text-justify: inter-word;"><b><i><font color="6300BEFF" size="5">Welcome to LearnEase.</font><br></b></i>

<p>At LearnEase, we believe that learning should be an empowering, engaging, and accessible experience for everyone.  our mission is to provide high-quality, innovative educational resources that help learners of all ages and backgrounds achieve their goals and unlock their potential.</p>

<b><u>Our Mission</b></u><br>
Our mission is to revolutionize the way people learn by offering a comprehensive range of courses and resources that cater to diverse learning needs. Whether you're looking to advance your career, explore new hobbies, or gain essential skills, we are dedicated to providing the tools and support you need to succeed.
<br>
<br><b><u>What We Offer</b></u></br>
<b>Interactive Learning:</b> Enjoy a dynamic learning experience with interactive content, quizzes, and hands-on projects that make learning engaging and effective.<br>
<br><b>Flexible Learning Paths:</b> Access our courses anytime, anywhere, and at your own pace. Our platform is designed to fit into your busy schedule, allowing you to learn on your terms.                        </div>
                </div>
        </div>
<br><br>


                        <!-- ABOUT SECTION END -->


<!-- FORM SECTION START -->                 
<script type="text/javascript">
        function om() {
            var isValid = true;

            // Helper function to display error messages
            function displayError(elementId, message) {
                document.getElementById(elementId).innerHTML = message;
                isValid = false;
            }

            // Reset error messages
            var errorElements = ["message","om","viraj", "dhyey"];
            errorElements.forEach(function(id) {
                document.getElementById(id).innerHTML = "";
            });
            
            var x = document.getElementById("o1").value;
            var y = document.getElementById("o3").value;
            var z = document.getElementById("o2").value;
            var a = document.getElementById("o4").value;
            
            if (x == "") {
                displayError("message", "* Please fill in the username");
            }
            if (x.length > 30) {
                displayError("message", "* Username must be less than 30 characters");
            }
            if (y == "") {
                displayError("om", "* Please fill in the address");
            }
            if (z == "") {
                displayError("viraj", "* Please fill in the number");
            }
            if (z.length > 10) {
                displayError("viraj", "* Only 10 digits are allowed");
            }

            return isValid; // If all validations pass, allow form submission
        }

        function clearMessages() {
            var errorElements = ["message", "om", "viraj", "dhyey"];
            errorElements.forEach(function(id) {
                document.getElementById(id).innerHTML = "";
            });
        }
    </script>

      <!-- FORM SECTION START -->

<div class="form">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h2>Contact</h2> <br>
                    <form class="row" action="contactinsert.php" method="POST" name="forms" onsubmit="return om()">
                        <div class="col-lg-11 col-sm-12">
                            Enter Name<br> 
                            <input type="text" name="name" placeholder="Please enter your name..." id="o1" class="form-control" style="background-color:aliceblue;"/>
                            <p id="message" style="color:red;margin-top: -1px;font-size: 12px;"></p>
                        </div>
                        <div class="col-lg-11 col-sm-12">
                            Enter Address<br> 
                            <input type="text" name="address" placeholder="Please enter your address..." id="o3" class="form-control" style="background-color:aliceblue;"/>
                            <p id="om" style="color:red;margin-top: -1px;font-size: 12px;"></p>
                        </div>
                        <div class="col-lg-11 col-sm-12">
                            Enter Mobile Number<br>
                            <input type="text" name="number" placeholder="+91" id="o2" class="form-control" style="background-color:aliceblue;">
                            <p id="viraj" style="margin-right: 68px;color:red;margin-top: -1px;font-size: 12px;"></p>
                        </div>
                        <div class="col-lg-11 col-sm-12">
                            Enter Message<br>
                            <textarea name="message" class="form-control" id="o4" style="height:100px;background-color:aliceblue;"></textarea>
                            <p id="dhyey" style="margin-right: 68px;color:red;margin-top: -1px;font-size: 12px;"></p>
                        </div>
                        <div class="col-lg-11 col-sm-12">   
                            <input type="submit" value="Send" class="btn btn-primary"/>
                            <input type="reset" value="Reset" class="btn btn-primary" onclick="clearMessages()"/>
                        </div>
                    </form>
                </div>

        <!-- FROM SECTION END -->

        <!-- MAP SECTION START -->
                <div class="col">
                    <div class="col-lg-12 mb-5">
                        <h2>Map</h2> <br><br>  
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d29536.458957661493!2d70.773332!3d22.275816550000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1714472923407!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
         <!-- MAP SECTION END -->
       
              
        <script>
                        document.getElementById("myform").addEventListener("submit", function(event) {
                                        event.preventDefault();
                                        var formData = new FormData(this);

                                        fetch("contactinsert.php", {
                                                method: "POST",
                                                body: formData
                                                        })
                                        .then(response => response.text())
                                });

        </script>

        </div>


          <!-- USEFUL LINK SECTION START -->

<div style="width:100%;background-color:#000000" id="contectus">
<div class="container">
  <div class="row">
    <div class="col col-lg-3 col-sm-8 mt-5">
        <a href="home_page.php">
        <img src="logo.png" width="90px" height="90px" id="image" style="border-radius: 50px;margin-left: 25px;margin-bottom: 10px;">
        </a> 

        <h4  style="color:#3DED97;"><span style="border-bottom:2px solid #3DED97;">Stay In Touch</span></h4><br>
        <p style="color:white;"><image src="phonecall.png" height="20px" width="20px">    (+91) 89802 59665</p>      
        <p style="color:white;"><image src="phonecall.png" height="20px" width="20px">    (+91) 99788 77316</p>      
    </div>

    <div class="col col-lg-3 col-sm-4 mt-5">
        <h4 style="color:#3DED97;margin-left:5px;"><span style="border-bottom:2px solid #3DED97;">Available Couses</sapn></h4>
        <br>

        <p style="font-size:15px;color:white;"> <li style="color:white;">  <a href="javaContent.html" id="footer"> JAVA</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="python.html"  id="footer"> PYTHON</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="ClangContent.html" id="footer">  C</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="phpContent.html" id="footer">  PHP</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="jsContent.html" id="footer">  JAVASCRIPT</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="c++Content.html" id="footer">  C++</a></p></li>
    </div>
    <div class="col col-lg-3 col-sm-8 mt-5">
        <h4 style="color:#3DED97;margin-left:5px;"><span style="border-bottom:2px solid #3DED97;">Quick Logins</span></h4><br>

        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="userlogin.php" id="footer">  User Login</a></p></li>
        <p style="font-size:15px;color:white;"> <li style="color:white;"> <a href="adminlogin.php"  id="footer">  Admin Login</a></p></li>
          </div>
                                
  </div>
       
</div>
        <!-- USEFUL LINK SECTION END -->
<div class="container">
        <div class="sticky">
                <a href="https://wa.link/xvuk2k"><image src="whatsappimg.png" width="50px" height="50px"></a>
        </div>
</div>

<!-- sidenav Start -->
<div id="mySidenav" class="social-links sidenav">
  <a href="https://www.facebook.com/" id="about">Facebook<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16" style="margin-left:100px;margin-top:-25px;">
  <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
</svg></a>
  <a href="https://www.instagram.com/" id="blog">Instagram<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16" style="margin-left:100px;margin-top:-25px;">
  <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
</svg></i></a>
  <a href="https://www.youtube.com/" id="projects">YouTube<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-youtube" viewBox="0 0 16 16" style="margin-left:100px;margin-top:-25px;">
  <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z"/>
</svg></a>
  

</div>
<!-- sidenav End -->

</body>
</html>