<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Student Registration Form</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f3f4f7;
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .header {
            max-width: 900px;
            margin: auto;
            text-align: center;
            padding: 25px;
            background: white;
            border-top: 4px solid #a855f7;
            border-radius: 10px;
            box-shadow: 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            
        }

        .header h1 {
            font-size: 36px;
            margin: 0;
            color: #7e22ce;
        }

        p {
            color: rgb(107, 107, 107);
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-top: 25px;
            border-left: 4px solid #c084fc;
            padding-left: 8px;
            color: #333;
            font-size: 22px;
            text-align:left;
        }

        .row {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .field {
            flex: 1;
            min-width: 250px;
            display: flex;
            flex-direction: column;
        }

        .section{
            padding: 20px;
            border-bottom: 1px solid rgb(209, 206, 206);
        }

        label {
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }

        input,
        select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="file"] {
            padding: 8px;
            width: 100%;
        border:0;
        }

        .file-input::file-selector-button{
            margin-right: 20px;
            border: none;
            background: #f3e8ff;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            color: #7e22ce;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .file-input:hover::file-selector-button{
            background-color: #e9d5ff;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #9333ea;
            border: none;
            font-size: 18px;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        
        button:hover {
            background: #7e22ce;
        }

        .message {
            margin-top: 25px;
            background: #d1fae5;
            padding: 12px;
            border-left: 5px solid #047857;
            color: #065f46;
            border-radius: 6px;
            display: none;
            text-align: center;
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 22px;
            }

            h2 {
                font-size: 18px;
            }

            input,
            select {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    
    <div class="header">
        <h1>Student Registration Form</h1>
        <p>Please fill out this form completely to register yourself.</p>
    </div>

    <div class="container">
        <form id="regForm" action="process.php" method="POST" enctype="multipart/form-data">

            <!-- Student Info -->
             <div class=" section">
            <h2>Student Information</h2>

            <div class="row">
                <div class="field">
                    <input type="text" id="fname" name="fname" placeholder="First Name" required>
                </div>

                <div class="field">
                    <input type="text" id="mname" name="mname" placeholder="Middle Name (Optional)">
                </div>

                <div class="field">
                    <input type="text" id="lname" name="lname" placeholder="Last Name" required>
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <input type="text" id="fatherName" name="fatherName" placeholder="Father's Name" required>
                </div>
                <div class="field">
                    <input type="text" id="motherName" name="motherName" placeholder="Mother's Name" required>
                </div>
            </div>

                <div class="row">
                    <div class="field">
                        <label>Date of Birth:</label>
                        <input type="date" id="dob" name="dob" value="" required>
                    </div>

                    <div class="field">
                        <label>Roll Number:</label>
                        <input type="text" id="roll" name="roll" placeholder="Roll Number" required>
                    </div>
                </div>
             </div>

                <!-- Address -->
                 <div class="section">
                <h2>Address</h2>

                <div class="row">
                    <div class="field">
                        <input type="text" id="street" name="street" placeholder="Street Address" required>
                    </div>

                    <div class="field">
                        <input type="text" id="city" name="city" placeholder="City" required>
                    </div>
                </div>

                <div class="row">
                    <div class="field">
                        <input type="text" id="state" name="state" placeholder="State/Province" required>
                    </div>

                    <div class="field">
                        <input type="text" id="zip" name="zip" placeholder="Zip Code" required>
                    </div>

                    <div class="field">
                        <input type="text" id="country" name="country" placeholder="Country" required>
                    </div>
                </div>
                 </div>

                <!-- Contact -->
                 <div class="section">
                <h2>Contact Information</h2>

                <div class="row">
                    <div class="field">
                        <input type="email" id="email" name="email" placeholder="Email" required>
                    </div>

                    <div class="field">
                        <input type="tel" id="tel" name="tel" placeholder="Phone Number" required>
                    </div>
                </div>
                 </div>

                <!-- Course -->
                 <div class=" section">
                <h2>Course Selection</h2>

                <div class="row">
                    <div class="field">
                        <label>Select Course:</label>
                        <select name="course" value="" required>
                            <option value="">-- Select Your Course --</option>
                            <option value="bca">BCA(Bachelor of Computer Applications)</option>
                            <option value="mca">MCA(Master of Computer Applications)</option>
                            <option value="bba">BBA(Bachelor of Business Administration)</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Admission Date:</label>
                        <input type="date" id="admissionDate" name="admissionDate" required>
                    </div>
                </div>
                 </div>

                 <div class="section">
                <h2>Credential Section</h2>

                <div class="row">
                    <div class="field">
                        <input type="text" id="username" name="username" placeholder="Username" pattern="^[A-Za-z0-9_]{4,20}$"
       title="Username must be 4-20 characters long and can include letters, numbers, and underscores." required>
                    </div>

                    <div class="field">
                        <input type="password" id="password" name="password" placeholder="Password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$"

       title="Password must be at least 8 characters long and include uppercase, lowercase, number, and special character." required>
                    </div>
                </div>
                 </div>

                <!-- Files -->
                <h2>Required Documents</h2>

                <div class="row">
                    <div class="field">
                        <label>Upload Photo (JPG/PNG):</label>
                        <input type="file" class="file-input" name="photo" accept="image/*" required>
                    </div>

                    <div class="field">
                        <label>Upload Marksheet (PDF/DOC):</label>
                        <input type="file" class="file-input" name="marksheet" accept=".pdf,.doc,.docx" required>
                    </div>

                    <div class="field">
                        <label>Upload Student Signature (Image/ PDF):</label>
                        <input type="file" class="file-input" name="signature" accept="image/*,.pdf" required>
                    </div>
                </div>

                <button type="submit" name="registration">Submit Registration</button>

                <div class="message" id="successMsg">
                    Registration submitted successfully!
                </div>

        </form>
    </div>

    <!-- <script>
        document.getElementById("regForm").addEventListener("submit", function (e) {
            e.preventDefault();
            document.getElementById("successMsg").style.display = "block";
            this.reset();

            setTimeout(() => {
                document.getElementById("successMsg").style.display = "none";
            }, 4000);
        });
    </script> -->

</body>

</html>