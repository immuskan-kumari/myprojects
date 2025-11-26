<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .dashboard-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px 35px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            color: #764ba2;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header-left p {
            color: #666;
            font-size: 14px;
        }

        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.4);
        }

        .btn-secondary {
            background: rgba(118, 75, 162, 0.1);
            color: #764ba2;
        }

        /* Profile Section */
        .profile-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            display: flex;
            gap: 30px;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            box-shadow: 0 8px 30px rgba(118, 75, 162, 0.3);
        }

        .profile-info h2 {
            color: #333;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .profile-info .role {
            color: #764ba2;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .profile-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
        }

        .meta-item i {
            color: #764ba2;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .card-header h3 {
            color: #333;
            font-size: 18px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(118, 75, 162, 0.1);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        .info-value {
            color: #333;
            font-size: 14px;
            font-weight: 600;
            text-align: right;
        }

        /* Documents Section */
        .documents-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .documents-section h3 {
            color: #333;
            font-size: 22px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .document-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border: 2px solid rgba(118, 75, 162, 0.2);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .document-card:hover {
            border-color: #764ba2;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(118, 75, 162, 0.2);
        }

        .document-card i {
            font-size: 40px;
            color: #764ba2;
            margin-bottom: 15px;
        }

        .document-card p {
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .document-card .doc-status {
            color: #28a745;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .header-right {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-left">
                <h1>Student Dashboard</h1>
                 <p>Welcome back, <?php echo  $_SESSION['username']  ?></p>
            </div>
           <div class="header-right">
    <a href="logout.php">
        <button class="btn btn-primary">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </a>
</div>

        </div>

        <!-- Profile Section -->
        <div class="profile-section">
            <div class="profile-header">
                <div class="profile-photo">
                <img src="uploads/<?php echo $_SESSION['photo']; ?>" alt="Photo" width="150">

                </div>
                <div class="profile-info">
                    
                    <h2><?php echo $_SESSION['fname'] ." ". $_SESSION['mname']." ". $_SESSION['lname'] ?></h2>
                    <p class="role">Computer Science Student</p>
                    <div class="profile-meta">
                        <div class="meta-item">
                            <i class="fas fa-id-badge"></i>
                            <span>Roll: <?php echo $_SESSION['roll'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>Admitted: <?php  $_SESSION['admissionDate'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards Grid -->
        <div class="info-grid">
            <!-- Personal Information -->
            <div class="info-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>Personal Information</h3>
                </div>
                <div class="info-row">
                    <span class="info-label">First Name</span>
                    <span class="info-value"><?php echo $_SESSION['fname']  ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Middle Name</span>
                    <span class="info-value"><?php echo  $_SESSION['mname'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Last Name</span>
                    <span class="info-value"><?php echo $_SESSION['lname']  ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date of Birth</span>
                    <span class="info-value"><?php echo $_SESSION['dob'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Username</span>
                    <span class="info-value"><?php echo $_SESSION['username'] ?></span>
                </div>
            </div>

            <!-- Family Information -->
            <div class="info-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Family Information</h3>
                </div>
                <div class="info-row">
                    <span class="info-label">Father's Name</span>
                    <span class="info-value"><?php echo $_SESSION['fatherName'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Mother's Name</span>
                    <span class="info-value"><?php echo $_SESSION['motherName']?></span>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="info-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-address-book"></i>
                    </div>
                    <h3>Contact Information</h3>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?php echo $_SESSION['email']?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value"><?php echo  $_SESSION['tel'] ?></span>
                </div>
            </div>

            <!-- Address Information -->
            <div class="info-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Address</h3>
                </div>
                <div class="info-row">
                    <span class="info-label">Street</span>
                    <span class="info-value">123 Main Street</span>
                </div>
                <div class="info-row">
                    <span class="info-label">City</span>
                    <span class="info-value">Patna</span>
                </div>
                <div class="info-row">
                    <span class="info-label">State</span>
                    <span class="info-value">Bihar</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ZIP Code</span>
                    <span class="info-value">800001</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Country</span>
                    <span class="info-value">India</span>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="info-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Academic Information</h3>
                </div>
                <div class="info-row">
                    <span class="info-label">Course</span>
                    <span class="info-value">B.Tech Computer Science</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Roll Number</span>
                    <span class="info-value">CS2024001</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Admission Date</span>
                    <span class="info-value">January 15, 2024</span>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="documents-section">
            <h3>
                <i class="fas fa-file-alt"></i>
                Documents & Files
            </h3>
            <div class="documents-grid">
                <div class="document-card">
                    <i class="fas fa-image"></i>
                    <p>Profile Photo</p>
                    <span class="doc-status">
                        <i class="fas fa-check-circle"></i>
                        Uploaded
                    </span>
                </div>
                <a href="uploads/<?php echo $_SESSION['marksheet']; ?>" target="_blank" class="document-card">
    <i class="fas fa-file-pdf"></i>
    <p>Marksheet</p>
    <span class="doc-status">
        <i class="fas fa-check-circle"></i>
        Uploaded
    </span>
</a>

<a href="uploads/<?php echo $_SESSION['signature']; ?>" target="_blank" class="document-card">
     <i class="fas fa-signature"></i>
                    <p>Signature</p>
                    <span class="doc-status">
                        <i class="fas fa-check-circle"></i>
                        Uploaded
                    </span>
</a>


               
            </div>
        </div>
    </div>
</body>
</html>