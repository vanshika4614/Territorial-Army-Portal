<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "territorial_army";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $run_min = (int)$_POST['run_min'];
    $run_sec = (int)$_POST['run_sec'];
    $height = (float)$_POST['height'];
    $weight = (float)$_POST['weight'];
    $chest = (float)$_POST['chest'];
    $medical = $_POST['medical'];

    $total_seconds = $run_min * 60 + $run_sec;
    $eligible = ($total_seconds <= 330 && $height >= 1.71 && $weight >= 50 && $chest >= 63) ? "Yes" : "No";

    $sql = "INSERT INTO candidates (name, phone, email, address, running_minutes, running_seconds, height, weight, chest, medical_issues, eligibility)
            VALUES ('$name', '$phone', '$email', '$address', $run_min, $run_sec, $height, $weight, $chest, '$medical', '$eligible')";
    $conn->query($sql);

    if ($eligible === "Yes") {
        $message = "
        <div style='color: green; text-align: center;'>
            <h2>🎉 Congratulations $name!</h2>
            <p>Welcome to the next step of your Territorial Army journey.</p>
            <p>Your dedication and discipline have brought you here — and we salute that! 🇮🇳</p>
        </div>";
    } else {
        $motivations = [
            "Keep pushing forward, you're closer than you think!",
            "Every champion was once a contender who refused to give up.",
            "Don't count the days, make the days count.",
            "Fall seven times, stand up eight.",
            "Believe you can and you're halfway there.",
            "Obstacles are those frightful things you see when you take your eyes off your goal.",
            "The future belongs to those who believe in the beauty of their dreams.",
            "Discipline is the bridge between goals and accomplishment.",
            "You may see me struggle, but you will never see me quit."
        ];
        $random_msg = $motivations[array_rand($motivations)];
        $message = "
        <div style='color: red; text-align: center;'>
            <h2>❌ Sorry $name, you're not eligible yet.</h2>
            <p>$random_msg</p>
        </div>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Territorial Army Progress Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            padding: 30px;
        }

        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin: 7px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .two-col {
            display: flex;
            gap: 10px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            margin-top: 15px;
            border: none;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
        }

        .result {
            text-align: center;
            margin-top: 25px;
        }
    </style>
</head>

<body>
    <div class="result">
        <?php
        if (!empty($message)) {
            echo $message;
        }
        ?>
    </div>


    <form method="POST">
        <h2>Progress Form</h2>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="phone" placeholder="Phone No." required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="address" placeholder="Address" required>

        <label>Running Time:</label>
        <div class="two-col">
            <input type="number" name="run_min" placeholder="Minutes" required>
            <input type="number" name="run_sec" placeholder="Seconds" required>
        </div>

        <input type="number" name="height" step="0.01" placeholder="Height (in meters)" required>
        <input type="number" name="weight" step="0.1" placeholder="Weight (in kg)" required>
        <input type="number" name="chest" step="0.1" placeholder="Chest (in cm)" required>

        <label>Medical Unfit Points:</label>
        <select name="medical" required>
            <option value="Vision">Vision</option>
            <option value="Hearing">Hearing</option>
            <option value="Cardiac Issue">Cardiac Issue</option>
            <option value="None of these">None of these</option>
        </select>

        <button type="submit">SUBMIT</button>
    </form>

</body>

</html>