
<?php
// ======================================
// 207 ROOM - USER RESERVATION PAGE
// ======================================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$showSuccess = isset($_GET['status']) && $_GET['status'] === 'success';

$errorMessage = '';

if (isset($_GET['status']) && $_GET['status'] === 'error') {
    $errorMessage = 'Unable to submit your request. Please check your information and try again.';
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>207 Room | User Reservation</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #f5f8fc;
    color: #293d55;
    min-height: 100vh;
}

/* NAVBAR */

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px 8%;
    background: white;
    border-bottom: 1px solid #edf1f6;
}

.logo {
    font-size: 23px;
    font-weight: 800;
    color: #4d91cc;
    letter-spacing: -1px;
}

.logo span {
    color: #293d55;
}

.back {
    text-decoration: none;
    color: #7690a9;
    font-size: 13px;
    font-weight: 600;
}

.back:hover {
    color: #4d91cc;
}

/* MAIN */

.main {
    max-width: 850px;
    margin: 55px auto;
    padding: 0 20px 60px;
}

.heading {
    text-align: center;
    margin-bottom: 35px;
}

.tag {
    display: inline-block;
    background: #e7f2ff;
    color: #5798d1;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 17px;
}

h1 {
    font-size: 34px;
    font-weight: 800;
    color: #263c55;
    letter-spacing: -1.5px;
    margin-bottom: 12px;
}

.subtitle {
    font-size: 14px;
    color: #8a9caf;
    line-height: 1.8;
}

/* INFORMATION */

.info-box {
    background: #eaf4ff;
    border: 1px solid #dcecff;
    padding: 18px 22px;
    border-radius: 14px;
    margin-bottom: 25px;
    font-size: 13px;
    line-height: 1.8;
    color: #547da5;
}

/* FORM CARD */

.form-card {
    background: white;
    padding: 38px;
    border-radius: 20px;
    border: 1px solid #edf1f6;
    box-shadow: 0 12px 40px rgba(54, 91, 130, 0.06);
}

.section-title {
    font-size: 16px;
    font-weight: 800;
    color: #34516e;
    margin-bottom: 23px;
    padding-bottom: 14px;
    border-bottom: 1px solid #edf1f6;
}

.form-section {
    margin-bottom: 35px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.full {
    grid-column: 1 / -1;
}

label {
    font-size: 12px;
    font-weight: 700;
    color: #536b84;
    margin-bottom: 9px;
}

.required {
    color: #e77d91;
}

input,
select,
textarea {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #e2eaf2;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    color: #354c65;
    background: #fbfdff;
    outline: none;
    transition: 0.2s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #77b3e9;
    background: white;
    box-shadow: 0 0 0 3px rgba(104, 170, 225, 0.12);
}

input::placeholder,
textarea::placeholder {
    color: #b1bdca;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

.hint {
    font-size: 11px;
    color: #a0afbe;
    margin-top: 7px;
}

/* TIME */

.time-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* SUBMIT */

.submit-btn {
    width: 100%;
    border: none;
    padding: 17px;
    border-radius: 12px;
    background: linear-gradient(135deg, #70afe5, #4b91cf);
    color: white;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: 0.25s;
    box-shadow: 0 7px 18px rgba(75, 145, 207, 0.2);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 23px rgba(75, 145, 207, 0.3);
}

.submit-btn:active {
    transform: scale(0.99);
}

/* ALERT */

.alert {
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 22px;
    font-size: 13px;
    line-height: 1.7;
}

.success {
    background: #e9f8ef;
    border: 1px solid #c9ecd5;
    color: #348657;
}

.error {
    background: #fff0f0;
    border: 1px solid #f5d2d2;
    color: #cb5555;
}

/* FOOTER */

.footer {
    text-align: center;
    padding: 25px 15px;
    color: #a4b2c0;
    font-size: 11px;
}

.footer strong {
    color: #699dcc;
}

/* RESPONSIVE */

@media(max-width: 600px) {

    .navbar {
        padding: 18px 6%;
    }

    .main {
        margin-top: 35px;
    }

    h1 {
        font-size: 27px;
    }

    .form-card {
        padding: 23px 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .full {
        grid-column: auto;
    }

    .time-grid {
        grid-template-columns: 1fr 1fr;
    }

}

</style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        207 <span>ROOM.</span>
    </div>

    <a href="index.php" class="back">
        ← Back to Home
    </a>

</nav>


<!-- MAIN -->

<main class="main">

    <div class="heading">

        <div class="tag">
            SELF LEARNING 207
        </div>

        <h1>Room Reservation</h1>

        <p class="subtitle">
            Book your learning space in advance.<br>
            Complete the form below to submit your reservation request.
        </p>

    </div>


    <!-- INFORMATION -->

    <div class="info-box">

        <strong>✦ Before making a reservation</strong><br>

        Please provide accurate information and select your preferred date and time.
        Your reservation will remain pending until the administrator reviews your request.

    </div>


    <!-- ALERTS -->

    <?php if ($showSuccess): ?>

        <div class="alert success">
            ✓ Your reservation request has been submitted successfully!
            Please wait for the administrator to review your request.
        </div>

    <?php endif; ?>


    <?php if ($errorMessage !== ''): ?>

        <div class="alert error">
            ✕ <?php echo htmlspecialchars($errorMessage); ?>
        </div>

    <?php endif; ?>


    <!-- FORM CARD -->

    <div class="form-card">

        <form action="send_reservation.php" method="POST" id="bookingForm">

            <!-- STUDENT INFORMATION -->

            <div class="form-section">

                <div class="section-title">
                    01. Student Information
                </div>

                <div class="form-grid">

                    <div class="form-group">

                        <label>
                            Student ID <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="student_id"
                            placeholder="Enter your student ID"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Full Name <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="fullname"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>


                    <div class="form-group full">

                        <label>
                             Department <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="department"
                            placeholder="Enter your faculty or department"
                            required
                        >

                    </div>


                    <div class="form-group full">

                        <label>
                            Email Address <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="example@email.com"
                            required
                        >

                        <span class="hint">
                            Your personal reservation tracking information will be sent to this email.
                        </span>

                    </div>

                </div>

            </div>


            <!-- RESERVATION INFORMATION -->

            <div class="form-section">

                <div class="section-title">
                    02. Reservation Details
                </div>

                <div class="form-grid">

                    <div class="form-group">

                        <label>
                            Booking Date <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="date"
                            min="<?php echo htmlspecialchars($today); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Number of People <span class="required">*</span>
                        </label>

                        <select name="people" required>

                            <option value="">Select number of people</option>

                            <?php for ($i = 1; $i <= 30; $i++): ?>

                                <option value="<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                    <?php echo $i === 1 ? 'Person' : 'People'; ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>


                    <div class="form-group full">

                        <label>
                            Reservation Time <span class="required">*</span>
                        </label>

                        <div class="time-grid">

                            <div>

                                <label for="start_time">
                                    Start Time
                                </label>

                                <input
                                    type="time"
                                    id="start_time"
                                    name="start_time"
                                    required
                                >

                            </div>


                            <div>

                                <label for="end_time">
                                    End Time
                                </label>

                                <input
                                    type="time"
                                    id="end_time"
                                    name="end_time"
                                    required
                                >

                            </div>

                        </div>

                        <span class="hint">
                            Please select your preferred starting and ending time.
                        </span>

                    </div>


                    <div class="form-group full">

                        <label>
                            Purpose of Reservation <span class="required">*</span>
                        </label>

                        <textarea
                            name="purpose"
                            placeholder="Please describe the purpose of your room reservation..."
                            required
                        ></textarea>

                    </div>

                </div>

            </div>


            <!-- SUBMIT -->

            <button type="submit" class="submit-btn">
                Submit Reservation Request →
            </button>

            <p class="hint" style="text-align:center; margin-top:15px;">

                By submitting this form, you agree to wait for administrator approval.

            </p>

        </form>

    </div>

</main>


<!-- FOOTER -->

<footer class="footer">

    © <?php echo date('Y'); ?>
    <strong>207 ROOM</strong>
    | Self Learning Space Reservation System

</footer>


<script>

// Check reservation time

document.getElementById('bookingForm').addEventListener('submit', function(e) {

    const start = document.getElementById('start_time').value;
    const end = document.getElementById('end_time').value;

    if (start && end && end <= start) {

        e.preventDefault();

        alert('End time must be later than start time.');

        return false;
    }

});

</script>

</body>
</html>
