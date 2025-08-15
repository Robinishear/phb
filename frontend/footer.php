<!-- Footer Section -->
<footer class="bg-primary text-white pt-5">
    <div class="container">
        <div class="row">
            <!-- Left Side: Contact Info -->
            <div class="col-md-4 mb-4">
                <h5>Contact Information</h5>
                <hr>
                <ul class="list-unstyled">
                    <li><strong>Location:</strong> Anandabazar, Sonargaon, Narayanganj</li>
                    <li><strong>Address:</strong> 1440, Sonargaon</li>
                    <li><strong>Email:</strong> info@bytibd.com</li>
                    <li><strong>Mobile:</strong> +880 1618731038</li>
                    <li><strong>Website:</strong> www.bytibd.com</li>
                </ul>
            </div>

            <!-- Center Side: Important Links -->
            <div class="col-md-4 mb-4">
                <h5>Important Links</h5>
                <hr>
                <ul class="list-unstyled">
                    <li><a href="success-student.php" class="text-white text-decoration-none">Student List</a></li>
                    <li><a href="verified-branch.php" class="text-white text-decoration-none">Branch List</a></li>
                    <li><a href="student-result.php" class="text-white text-decoration-none">Students Results</a></li>
                    <li><a href="registration.php" class="text-white text-decoration-none">Branch Apply</a></li>
                    <li><a href="success-student.php" class="text-white text-decoration-none">Success Students</a></li>
                </ul>
            </div>
            
            <!-- Right Side: Important Links -->
            <div class="col-md-4 mb-4">
                <h5>National Helps</h5>
                <hr>
                
                <img src="img/footer.png" alt="National Helps" class="img-fluid rounded shadow" style="max-width: 300px;">

                
            </div>
        </div>

        <hr class="border-light">

        <!-- Bottom Section -->
        <div class="row align-items-center pb-3">
            <!-- Left: Copyright -->
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <p class="mb-0">&copy; <?php echo date("Y"); ?> All rights reserved.</p>
            </div>

            <!-- Right: Developer Info -->
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">
                    Development - <a href="https://facebook.com/masudgaanwala" target="_blank" class="text-white text-decoration-none">Masud Rana</a>
                    
                </p>
            </div>
        </div>
    </div>
</footer>


<!-- Back to Top Button -->
<button type="button" class="btn btn-dark btn-sm" id="btn-back-to-top">
    ⬆ Top
</button>

<!-- Back to Top Script -->
<script>
    // Get the button
    let mybutton = document.getElementById("btn-back-to-top");

    // Show the button when the user scrolls down 200px
    window.onscroll = function () {
        if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    };

    // Scroll to top when button is clicked
    mybutton.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

<!-- Button Style -->
<style>
    #btn-back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        z-index: 999;
        padding: 10px 15px;
        border-radius: 50px;
    }
</style>
