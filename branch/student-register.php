<?php include 'student-register-code.php' ?>
 
    <!-- Student Registration Form -->
    <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="student_name" class="form-label">Student Name</label>
                <input type="text" class="form-control" id="student_name" name="student_name" required autofocus>
            </div>
            <div class="col-md-4 mb-3">
                <label for="father_name" class="form-label">Father Name</label>
                <input type="text" class="form-control" id="father_name" name="father_name" required autofocus>
            </div>
            <div class="col-md-4 mb-3">
                <label for="mother_name" class="form-label">Mother Name</label>
                <input type="text" class="form-control" id="mother_name" name="mother_name" required autofocus>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required autofocus>
            </div>
            <div class="col-md-3 mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="passport_number" class="form-label">Passport/NID No.</label>
                <input type="text" class="form-control" id="passport_number" name="passport_number">
            </div>
            <div class="col-md-3 mb-3">
                <label for="guardian_phone" class="form-label">Guardian Phone Number</label>
                <input type="text" class="form-control" id="guardian_phone" name="guardian_phone" required>
            </div>
        </div>
        <!-- District and Thana Selection -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="student_address" class="form-label">Student Address</label>
                <input type="text" class="form-control" id="student_address" name="student_address" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="district" class="form-label">District</label>
                <select class="form-control" id="district" name="district" required>
                    <option value="" disabled selected>Select District</option>
                    <?php
                    foreach ($districts as $district) {
                        echo '<option value="' . htmlspecialchars($district['district']) . '">' . htmlspecialchars($district['district']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="thana" class="form-label">Thana</label>
                <select class="form-control" id="thana" name="thana" required>
                    <option value="" disabled selected>Select Thana</option>
                </select>
            </div>
        </div>

        <!-- Course, Duration, Session, Qualification -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="search_course" class="form-label">Search Course</label>
                <select class="form-control" id="search_course" name="search_course" required style="width: 100%"></select>

            </div>
            <div class="col-md-4 mb-3">
                <label for="duration" class="form-label">Duration</label>
                <select class="form-control" id="duration" name="duration" required>
                    <option value="" disabled selected>Select a duration</option>
                    <?php
                    foreach ($durations as $duration_option) {
                        echo '<option value="' . htmlspecialchars($duration_option['duration_name']) . '">' . htmlspecialchars($duration_option['duration_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="session" class="form-label">Session</label>
                <select class="form-control" id="session" name="session" required>
                    <option value="" disabled selected>Select session</option>
                    <?php
                    foreach ($sessions as $session_option) {
                        echo '<option value="' . htmlspecialchars($session_option['session_name']) . '">' . htmlspecialchars($session_option['session_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        <!-- Institute and Picture -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="education_qualification" class="form-label">Education Qualification</label>
                <select class="form-control" id="education_qualification" name="education_qualification" required>
                    <option value="" disabled selected>Select qualification</option>
                    <?php
                    foreach ($qualifications as $qualification_option) {
                        echo '<option value="' . htmlspecialchars($qualification_option['qualification_name']) . '">' . htmlspecialchars($qualification_option['qualification_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
    <label for="institute" class="form-label">Institute</label>

    <!-- দেখানোর জন্য ডিসেবল করা সিলেক্ট -->
    <select class="form-control" disabled>
        <option selected><?= htmlspecialchars($institute_name) ?></option>
    </select>

    <!-- সাবমিট করার জন্য হিডেন ইনপুট -->
    <input type="hidden" name="institute" value="<?= htmlspecialchars($institute_name) ?>">
</div>


            <div class="col-md-4 mb-3">
                <label for="picture" class="form-label">Picture</label>
                <input type="file" class="form-control" id="picture" name="picture" required>
            </div>
            
        </div>

        <div class="row">
            <p class=""> ID Card Information </p>
            <hr>
            <div class="col-md-6 mb-3">
                <label for="issue_date" class="form-label">Issue Date</label>
                <input type="date" class="form-control" id="issue_date" name="issue_date">
            </div>
            <div class="col-md-6 mb-3">
                <label for="expire_date" class="form-label">Expire Date</label>
                <input type="date" class="form-control" id="expire_date" name="expire_date">
            </div>
            
        </div>

        <div style="display: none" class="row">
            <p class=""> Results Details </p>
            <hr>
            <div class="col-md-4 mb-3">
                    <label for="examination_held" class="form-label">Examination Held</label>
                    <select class="form-control" id="examination_held" name="examination_held">
                        <option value="" disabled selected>Select a month</option>
                        <option value="January">January</option>
                        <option value="February">February</option>
                        <option value="March">March</option>
                        <option value="April">April</option>
                        <option value="May">May</option>
                        <option value="June">June</option>
                        <option value="July">July</option>
                        <option value="August">August</option>
                        <option value="September">September</option>
                        <option value="October">October</option>
                        <option value="November">November</option>
                        <option value="December">December</option>
                    </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="publication" class="form-label">Publication Result</label>
                <input type="date" class="form-control" id="publication" name="publication" >
            </div>
            <div class="col-md-4 mb-3">
                <label for="full_mark" class="form-label">Full Mark</label>
                <input type="number" class="form-control" id="full_mark" name="full_mark" >
            </div>
            
        </div>
        <div style="display: none" class="row">
            <div class="col-md-2 mb-3">
                <label for="written" class="form-label">Written</label>
                <input type="number" class="form-control" id="written" name="written" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="practical" class="form-label">Practical</label>
                <input type="number" class="form-control" id="practical" name="practical" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="viva" class="form-label">Viva</label>
                <input type="number" class="form-control" id="viva" name="viva" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="total" class="form-label">Total</label>
                <input type="number" class="form-control" id="total" name="total" readonly >
            </div>
            <div class="col-md-2 mb-3">
                <label for="letter_grade" class="form-label">Letter Grade</label>
                <select class="form-control" id="letter_grade" name="letter_grade">
                        <option value="" disabled selected>Select a Grade</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B">B</option>
                        <option value="B-">B-</option>
                        <option value="C">C</option>
                        <option value="C-">C-</option>
                        <option value="D">D</option>
                        <option value="F">F</option>
                </select>
            </div>
            <div class="col-md-2 mb-3">
                <label for="cgpa" class="form-label">CGPA</label>
                <input type="number" class="form-control" id="cgpa" name="cgpa" >
            </div>
            
        </div>
        

        <button type="submit" class="btn btn-danger w-100">Submit</button>
    </form>
</div>

<!-- AJAX Script to fetch Thana based on selected District -->
<script src="script.js"></script>

</body>
</html>
