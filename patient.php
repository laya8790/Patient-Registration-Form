<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", serif;
            background: #f4f8fb;
            color: #222;
        }

        /* NAVBAR */
        .navbar {
            background: #12343b;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #55d6be;
        }

        .nav-text {
            color: #ddd;
            font-size: 16px;
        }

        /* HERO */
        .hero {
            min-height: 300px;
            background: linear-gradient(135deg, #159a9c, #55d6be);
            color: white;
            padding: 55px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 46px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 19px;
            line-height: 1.6;
        }

        .medical-icon {
            font-size: 120px;
        }

        /* MAIN */
        .main {
            width: 90%;
            max-width: 850px;
            margin: 40px auto;
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.1);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-title h2 {
            font-size: 30px;
            color: #12343b;
        }

        .form-title p {
            color: #777;
            margin-top: 8px;
            font-size: 16px;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .field {
            flex: 1;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
            font-size: 17px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 12px;
            outline: none;
            font-size: 16px;
            font-family: "Times New Roman", serif;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #159a9c;
            box-shadow: 0 0 0 3px rgba(21,154,156,0.1);
        }

        textarea {
            resize: vertical;
        }

        /* GENDER */
        .gender-box {
            display: flex;
            gap: 25px;
            padding: 10px 0;
        }

        .gender-box input {
            width: auto;
        }

        .gender-box label {
            display: inline;
            font-weight: normal;
            margin-left: 5px;
        }

        /* BUTTON */
        .register-btn {
            width: 100%;
            padding: 17px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #159a9c, #55d6be);
            color: white;
            font-size: 19px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            font-family: "Times New Roman", serif;
        }

        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(21,154,156,0.3);
        }

        /* RESULT */
        .result {
            margin-top: 30px;
            background: #12343b;
            color: white;
            padding: 30px;
            border-radius: 20px;
        }

        .result h2 {
            color: #55d6be;
            margin-bottom: 20px;
            text-align: center;
        }

        .result p {
            padding: 10px 0;
            border-bottom: 1px solid #31555b;
            font-size: 17px;
        }

        .success {
            text-align: center;
            margin-top: 20px;
            color: #55d6be;
            font-size: 18px;
            font-weight: bold;
        }

        .error {
            background: #ffe5e5;
            color: #d60000;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }

        /* FOOTER */
        footer {
            background: #12343b;
            color: #aaa;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            font-size: 16px;
        }

        footer strong {
            color: #55d6be;
        }

        /* MOBILE */
        @media(max-width: 650px) {

            .hero {
                text-align: center;
                justify-content: center;
            }

            .hero h1 {
                font-size: 36px;
            }

            .medical-icon {
                display: none;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            .form-box {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🏥 MediCare</div>
    <div class="nav-text">Care • Health • Wellness</div>
</div>

<!-- HERO -->
<section class="hero">

    <div class="hero-text">
        <h1>Healthy Life.<br>Better Care. ❤️</h1>

        <p>
            Welcome to our patient registration system.
            Register your details easily and schedule your appointment.
        </p>
    </div>

    <div class="medical-icon">
        🩺
    </div>

</section>

<!-- FORM -->
<div class="main">

<div class="form-box">

    <div class="form-title">
        <h2>🏥 Patient Registration</h2>
        <p>Please fill in your details to register for an appointment.</p>
    </div>

    <form method="POST" action="">

        <div class="row">

            <div class="field">
                <label>👤 Patient Name</label>

                <input type="text"
                       name="patient_name"
                       placeholder="Enter patient name"
                       required>
            </div>

            <div class="field">
                <label>🔢 Age</label>

                <input type="number"
                       name="age"
                       min="1"
                       placeholder="Enter age"
                       required>
            </div>

        </div>

        <div class="field">

            <label>⚧ Gender</label>

            <div class="gender-box">

                <div>
                    <input type="radio"
                           id="male"
                           name="gender"
                           value="Male"
                           required>
                    <label for="male">Male</label>
                </div>

                <div>
                    <input type="radio"
                           id="female"
                           name="gender"
                           value="Female">
                    <label for="female">Female</label>
                </div>

                <div>
                    <input type="radio"
                           id="other"
                           name="gender"
                           value="Other">
                    <label for="other">Other</label>
                </div>

            </div>

        </div>

        <div class="row">

            <div class="field">
                <label>📧 Email</label>

                <input type="email"
                       name="email"
                       placeholder="Enter email address"
                       required>
            </div>

            <div class="field">
                <label>📱 Mobile Number</label>

                <input type="text"
                       name="mobile"
                       placeholder="Enter mobile number"
                       required>
            </div>

        </div>

        <div class="field">

            <label>🏠 Address</label>

            <textarea name="address"
                      rows="4"
                      placeholder="Enter complete address"
                      required></textarea>

        </div>

        <div class="row">

            <div class="field">

                <label>🩹 Symptoms</label>

                <select name="symptoms" required>

                    <option value="">
                        -- Select Symptoms --
                    </option>

                    <option value="Fever">
                        Fever
                    </option>

                    <option value="Cough">
                        Cough
                    </option>

                    <option value="Headache">
                        Headache
                    </option>

                    <option value="Cold">
                        Cold
                    </option>

                    <option value="Body Pain">
                        Body Pain
                    </option>

                </select>

            </div>

            <div class="field">

                <label>📅 Appointment Date</label>

                <input type="date"
                       name="appointment_date"
                       required>

            </div>

        </div>

        <button class="register-btn"
                type="submit"
                name="submit">

            📝 Register Patient

        </button>

    </form>


<?php

if (isset($_POST['submit'])) {

    /* Retrieve values using $_POST */

    $name = $_POST['patient_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $symptoms = $_POST['symptoms'];
    $date = $_POST['appointment_date'];


    /* Validation */

    if (
        empty($name) ||
        empty($age) ||
        empty($gender) ||
        empty($email) ||
        empty($mobile) ||
        empty($address) ||
        empty($symptoms) ||
        empty($date)
    ) {

        echo "<div class='error'>
                ❌ Please fill in all required fields.
              </div>";

    } else {

        /* Display Patient Information */

        echo "<div class='result'>";

        echo "<h2>📋 Patient Information</h2>";

        echo "<p>
                <b>👤 Patient Name:</b> "
                . htmlspecialchars($name) .
             "</p>";

        echo "<p>
                <b>🔢 Age:</b> "
                . htmlspecialchars($age) .
             "</p>";

        echo "<p>
                <b>⚧ Gender:</b> "
                . htmlspecialchars($gender) .
             "</p>";

        echo "<p>
                <b>📧 Email:</b> "
                . htmlspecialchars($email) .
             "</p>";

        echo "<p>
                <b>📱 Mobile Number:</b> "
                . htmlspecialchars($mobile) .
             "</p>";

        echo "<p>
                <b>🏠 Address:</b> "
                . htmlspecialchars($address) .
             "</p>";

        echo "<p>
                <b>🩹 Symptoms:</b> "
                . htmlspecialchars($symptoms) .
             "</p>";

        echo "<p>
                <b>📅 Appointment Date:</b> "
                . htmlspecialchars($date) .
             "</p>";

        echo "<div class='success'>
                ✅ Patient Registration Successful!
              </div>";

        echo "</div>";
    }
}

?>

</div>
</div>

<!-- FOOTER -->
<footer>
    Made with ❤️ for <strong>MediCare</strong> | Patient Registration System
</footer>

</body>
</html>